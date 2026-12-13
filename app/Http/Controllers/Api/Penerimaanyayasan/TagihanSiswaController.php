<?php

namespace App\Http\Controllers\Api\Penerimaanyayasan;

use App\Http\Controllers\Controller;
use App\Models\Master\Siswa;
use App\Models\Master\TarifPendapatan;
use App\Models\TagihanSiswa\TagihanSiswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TagihanSiswaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->toString();
        $items = TagihanSiswa::with([
            'siswa:id,nis,nama,kelas',
            'rincian.jenisPendapatan:id,jenis_pendapatan',
        ])
            ->where('flag', '<>', '1')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($filter) use ($search) {
                    $filter->where('nomor_tagihan', 'like', "%{$search}%")
                        ->orWhereHas('siswa', fn ($siswa) => $siswa
                            ->where('nis', 'like', "%{$search}%")
                            ->orWhere('nama', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('tanggal_tagihan')
            ->orderByDesc('id')
            ->simplePaginate($request->integer('per_page', 10));

        return new JsonResponse($items);
    }

    public function siswa(): JsonResponse
    {
        return new JsonResponse(
            Siswa::where('flag', '<>', '1')
                ->orderBy('nama')
                ->get(['nis', 'nama', 'kelas']),
        );
    }

    public function preview(Request $request): JsonResponse
    {
        $nis = $request->validate(['nis' => ['required', 'string', 'exists:msiswa,nis']])['nis'];

        return new JsonResponse($this->pendapatanSiswa($nis));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nis' => ['required', 'string', 'exists:msiswa,nis'],
            'tanggal_tagihan' => ['required', 'date'],
            'periode' => ['required', 'date_format:Y-m'],
            'jatuh_tempo' => ['nullable', 'date'],
            'jenispendapatan' => ['required', 'array', 'min:1'],
            'jenispendapatan.*' => ['integer', 'exists:jenis_pendapatan,id'],
        ], [
            'nis.required' => 'Siswa wajib dipilih.',
            'periode.required' => 'Periode tagihan wajib diisi.',
            'jenispendapatan.min' => 'Pilih minimal satu jenis pendapatan.',
        ]);

        $tagihan = DB::transaction(function () use ($validated) {
            $sudahAda = TagihanSiswa::where('nis', $validated['nis'])
                ->where('periode', $validated['periode'])
                ->where('flag', '<>', '1')
                ->lockForUpdate()
                ->exists();

            if ($sudahAda) {
                abort(422, 'Tagihan siswa untuk periode ini sudah dibuat.');
            }

            $pendapatanTerpilih = collect($validated['jenispendapatan'])->map(fn ($id) => (int) $id)->unique()->values();
            $rincian = collect($this->pendapatanSiswa($validated['nis'])['rincian'])
                ->whereIn('jenispendapatan', $pendapatanTerpilih)
                ->values();

            if ($rincian->count() !== $pendapatanTerpilih->count()) {
                abort(422, 'Jenis pendapatan yang dipilih tidak sesuai dengan data siswa atau tarifnya belum tersedia.');
            }

            $tagihan = TagihanSiswa::create([
                'nis' => $validated['nis'],
                'tanggal_tagihan' => $validated['tanggal_tagihan'],
                'periode' => $validated['periode'],
                'jatuh_tempo' => $validated['jatuh_tempo'] ?? null,
                'total_tagihan' => $rincian->sum('nilai_tagihan'),
            ]);

            $tagihan->update([
                'nomor_tagihan' => sprintf('TS/%s/%06d', str_replace('-', '', $validated['periode']), $tagihan->id),
            ]);

            $tagihan->rincian()->createMany($rincian->map(fn ($item) => [
                'jenispendapatan' => $item['jenispendapatan'],
                'tarif' => $item['tarif'],
                'persentase_diskon' => $item['persentase_diskon'],
                'nilai_diskon' => $item['nilai_diskon'],
                'nilai_tagihan' => $item['nilai_tagihan'],
            ])->all());

            return $tagihan;
        });

        return new JsonResponse([
            'data' => $this->detail($tagihan->id),
            'message' => 'Tagihan siswa berhasil dibuat.',
        ]);
    }

    private function pendapatanSiswa(string $nis): array
    {
        $siswa = Siswa::with([
            'pendapatanSiswa.jenisPendapatanData:id,jenis_pendapatan',
            'pendapatanSiswa.diskonData:id,persentase_diskon',
        ])->where('flag', '<>', '1')->where('nis', $nis)->firstOrFail();

        $jenisPendapatan = $siswa->pendapatanSiswa->pluck('jenispendapatan');
        $tarif = TarifPendapatan::where('flag', '<>', '1')
            ->where('kelas', $siswa->kelas)
            ->whereIn('jenispendapatan', $jenisPendapatan)
            ->get(['jenispendapatan', 'nilai'])
            ->keyBy('jenispendapatan');

        return [
            'siswa' => $siswa->only(['nis', 'nama', 'kelas']),
            'rincian' => $siswa->pendapatanSiswa
                ->filter(fn ($pendapatan) => $tarif->has($pendapatan->jenispendapatan))
                ->map(function ($pendapatan) use ($tarif) {
                    $nilaiTarif = (float) $tarif->get($pendapatan->jenispendapatan)->nilai;
                    $persentaseDiskon = (float) ($pendapatan->diskonData?->persentase_diskon ?? 0);
                    $nilaiDiskon = round($nilaiTarif * ($persentaseDiskon / 100), 2);

                    return [
                        'jenispendapatan' => $pendapatan->jenispendapatan,
                        'jenis_pendapatan' => $pendapatan->jenisPendapatanData?->jenis_pendapatan,
                        'tarif' => $nilaiTarif,
                        'persentase_diskon' => $persentaseDiskon,
                        'nilai_diskon' => $nilaiDiskon,
                        'nilai_tagihan' => max(0, $nilaiTarif - $nilaiDiskon),
                    ];
                })
                ->values(),
        ];
    }

    private function detail(int $id): TagihanSiswa
    {
        return TagihanSiswa::with([
            'siswa:id,nis,nama,kelas',
            'rincian.jenisPendapatan:id,jenis_pendapatan',
        ])->findOrFail($id);
    }
}
