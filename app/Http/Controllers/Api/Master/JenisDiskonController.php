<?php

namespace App\Http\Controllers\Api\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\JenisDiskon;
use App\Models\Master\JenisPendapatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JenisDiskonController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = JenisDiskon::with('pendapatanData:id,jenis_pendapatan,cara_bayar')
            ->where('flag', '<>', '1')
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->input('search');

                $query->where(function ($filter) use ($search) {
                    $filter->where('jenisdiskon', 'like', "%{$search}%")
                        ->orWhereHas('pendapatanData', fn ($pendapatan) => $pendapatan->where('jenis_pendapatan', 'like', "%{$search}%"));
                });
            })
            ->when($request->filled('jenispendapatan'), function ($query) use ($request) {
                $query->where('jenispendapatan', $request->integer('jenispendapatan'));
            })
            ->orderBy('jenisdiskon');
        return new JsonResponse($query->simplePaginate($request->integer('per_page', 10)));
    }

    public function pendapatan(): JsonResponse
    {
        return new JsonResponse(
            JenisPendapatan::where(function ($query) {
                $query->where('flag', '<>', '1')->orWhereNull('flag');
            })
                ->orderBy('jenis_pendapatan')
                ->get(['id', 'jenis_pendapatan', 'cara_bayar']),
        );
    }

    public function store(Request $request): JsonResponse
    {
        $id = $request->input('id');
        $validated = $request->validate([
            'id' => ['nullable', 'integer', 'exists:jenis_diskon,id'],
            'jenisdiskon' => ['required', 'string', 'max:100', Rule::unique('jenis_diskon', 'jenisdiskon')->ignore($id)],
            'persentase_diskon' => ['required', 'numeric', 'min:0', 'max:100'],
            'jenispendapatan' => ['required', 'integer', 'exists:jenis_pendapatan,id'],
        ], [
            'jenisdiskon.required' => 'Jenis diskon wajib diisi.',
            'jenisdiskon.unique' => 'Jenis diskon sudah tersedia.',
            'persentase_diskon.required' => 'Persentase diskon wajib diisi.',
            'persentase_diskon.max' => 'Persentase diskon maksimal 100%.',
            'jenispendapatan.required' => 'Jenis pendapatan wajib dipilih.',
            'jenispendapatan.exists' => 'Jenis pendapatan yang dipilih tidak valid.',
        ]);
        $data = DB::transaction(function () use ($id, $validated) {
            return JenisDiskon::updateOrCreate(
                ['id' => $id],
                [
                    'jenisdiskon' => $validated['jenisdiskon'],
                    'persentase_diskon' => $validated['persentase_diskon'],
                    'jenispendapatan' => $validated['jenispendapatan'],
                ],
            );
        });

        return new JsonResponse([
            'data' => $data->load('pendapatanData:id,jenis_pendapatan,cara_bayar'),
            'message' => $id ? 'Jenis diskon berhasil diperbarui.' : 'Jenis diskon berhasil ditambahkan.',
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $id = $request->validate(['id' => ['required', 'integer', 'exists:jenis_diskon,id']])['id'];
        JenisDiskon::findOrFail($id)->update(['flag' => '1']);
        return new JsonResponse(['status' => 'OK', 'message' => 'Jenis diskon berhasil dihapus.']);
    }
}
