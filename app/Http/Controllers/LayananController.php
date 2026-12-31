<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LayananController extends Controller
{
    public function index()
    {
        return view('logistics.layanan', [
            'layanan' => Layanan::orderBy('layanan_id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $layanan = Layanan::create($this->validated($request));

        return redirect()->route('admin.layanan')->with('success', "Layanan {$layanan->jenis} berhasil ditambahkan.");
    }

    public function update(Request $request, Layanan $layanan)
    {
        $layanan->update($this->validated($request, $layanan));

        return redirect()->route('admin.layanan')->with('success', "Layanan {$layanan->jenis} berhasil diperbarui.");
    }

    public function destroy(Layanan $layanan)
    {
        try {
            $layanan->delete();
        } catch (QueryException $e) {
            if ($e->getCode() !== '23000') {
                throw $e;
            }

            return redirect()->route('admin.layanan')->with('error', "Layanan {$layanan->jenis} tidak bisa dihapus karena masih dipakai data pengiriman.");
        }

        return redirect()->route('admin.layanan')->with('success', "Layanan {$layanan->jenis} berhasil dihapus.");
    }

    private function validated(Request $request, ?Layanan $layanan = null): array
    {
        return $request->validate([
            'jenis' => ['required', Rule::in(array_filter(['Kilat/Express', 'Same Day', 'Reguler', 'Ekonomi', $layanan?->jenis])), Rule::unique('layanan', 'jenis')->ignore($layanan?->layanan_id, 'layanan_id')],
            'harga_perkg' => ['required', 'integer', 'min:1', 'max:10000000'],
            'estimasi' => ['required', 'string', 'max:50'],
        ], [
            'required' => ':attribute wajib diisi.',
            'in' => ':attribute tidak tersedia.',
            'unique' => ':attribute tersebut sudah ada.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute terlalu besar atau panjang.',
        ], [
            'jenis' => 'Jenis layanan',
            'harga_perkg' => 'Harga per kg',
            'estimasi' => 'Estimasi',
        ]);
    }
}
