<?php

namespace App\Http\Controllers\Api\Master;

use App\Http\Controllers\Controller;
use App\Models\Master\Subunit;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubunitController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = $this->querySubunit($request->string('search')->toString());

        return new JsonResponse($query->simplePaginate($request->integer('per_page', 10)));
    }

    public function all(Request $request): JsonResponse
    {
        return new JsonResponse($this->querySubunit($request->string('search')->toString())->get());
    }

    public function store(Request $request): JsonResponse
    {
        $id = $request->input('id');
        $validated = $request->validate([
            'id' => ['nullable', 'integer', 'exists:subunit,id'],
            'namasubunit' => ['required', 'string', 'max:100'],
            'unit' => ['required', 'string', 'max:20', 'exists:unit,kode'],
        ], [
            'namasubunit.required' => 'Nama subunit wajib diisi.',
            'unit.required' => 'Unit wajib dipilih.',
            'unit.exists' => 'Unit yang dipilih tidak valid.',
        ]);

        $subunit = DB::transaction(function () use ($id, $validated) {
            if ($id) {
                $subunit = Subunit::findOrFail($id);
                $subunit->update($validated);

                return $subunit;
            }

            return Subunit::create([
                ...$validated,
                'kode' => $this->buatKodeSubunit(),
            ]);
        });

        return new JsonResponse([
            'data' => $subunit->load('unitData:id,kode,nama_unit'),
            'message' => $id ? 'Data subunit berhasil diperbarui.' : 'Data subunit berhasil ditambahkan.',
        ]);
    }

    public function destroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'integer', 'exists:subunit,id'],
        ]);

        $subunit = Subunit::findOrFail($validated['id']);
        $subunit->update(['flag' => '1']);

        return new JsonResponse([
            'status' => 'OK',
            'message' => 'Data subunit berhasil dihapus.',
        ]);
    }

    private function querySubunit(string $search = '')
    {
        return Subunit::with('unitData:id,kode,nama_unit')
            ->where('flag', '<>', '1')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($filter) use ($search) {
                    $filter->where('kode', 'like', "%{$search}%")
                        ->orWhere('namasubunit', 'like', "%{$search}%")
                        ->orWhere('unit', 'like', "%{$search}%");
                });
            })
            ->orderBy('namasubunit');
    }

    private function buatKodeSubunit(): string
    {
        $kodeTerakhir = Subunit::query()
            ->lockForUpdate()
            ->orderByDesc('id')
            ->value('kode');
        $nomorTerakhir = 0;

        if (preg_match('/^SBU(\d+)$/', (string) $kodeTerakhir, $cocok)) {
            $nomorTerakhir = (int) $cocok[1];
        }

        return 'SBU'.str_pad((string) ($nomorTerakhir + 1), 4, '0', STR_PAD_LEFT);
    }
}
