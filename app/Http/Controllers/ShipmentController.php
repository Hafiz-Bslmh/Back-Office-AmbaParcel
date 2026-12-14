<?php

namespace App\Http\Controllers;

use App\Models\Courier;
use App\Models\Shipment;
use App\Models\TrackingLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Shipment::with('courier')->latest();

        if ($request->filled('q')) {
            $query->where(fn ($q) => $q
                ->where('no_resi', 'like', '%' . $request->q . '%')
                ->orWhere('nama_pengirim', 'like', '%' . $request->q . '%')
                ->orWhere('nama_penerima', 'like', '%' . $request->q . '%'));
        }
        if ($request->filled('status') && $request->status !== 'ALL') {
            $query->where('status', $request->status);
        }

        $shipments = $query->paginate(12)->withQueryString();
        $couriers = Courier::where('status', 'Aktif')->orderBy('nama')->get();

        return view('logistics.shipments', compact('shipments', 'couriers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'wilayah' => 'required|string|max:100',
            'nama_pengirim' => 'required|string|max:150',
            'kota_pengirim' => 'required|string|max:100',
            'nama_penerima' => 'required|string|max:150',
            'kota_penerima' => 'required|string|max:100',
            'alamat_penerima' => 'required|string|max:500',
            'layanan' => ['required', Rule::in(['EZ', 'Super', 'Eco'])],
            'berat' => 'required|numeric|min:0.1|max:500',
            'kurir_id' => 'nullable|exists:kurir,id',
            'cod' => 'nullable|boolean',
            'nominal_cod' => 'nullable|required_if:cod,1|integer|min:1000',
        ]);

        $tarif = $data['layanan'] === 'Super' ? 25000 : ($data['layanan'] === 'Eco' ? 9000 : 14000);

        $data['no_resi'] = 'AP' . now()->format('ymd') . strtoupper(Str::random(6));
        $data['ongkir'] = (int) round($data['berat'] * $tarif);
        $data['cod'] = $request->boolean('cod');
        $data['nominal_cod'] = $data['cod'] ? (int) $request->nominal_cod : 0;
        $data['cod_terverifikasi'] = ! $data['cod'];
        $data['status'] = 'SEDANG_DIKIRIM';

        $paket = Shipment::create($data);

        TrackingLog::create([
            'paket_id' => $paket->id,
            'status' => $paket->status,
            'lokasi' => 'Drop Point Input Pusat',
            'catatan' => 'Resi diterbitkan dan paket masuk sistem.',
        ]);

        return redirect()->route('admin.shipments')
            ->with('success', 'Resi ' . $paket->no_resi . ' berhasil dibuat.');
    }

    public function show(Shipment $shipment)
    {
        $shipment->load(['courier', 'logs']);

        return view('logistics.show-shipment', compact('shipment'));
    }

    public function updateStatus(Request $request, Shipment $shipment)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['TIBA_DI_HUB', 'SEDANG_DIKIRIM', 'TERKIRIM', 'KENDALA'])],
            'lokasi' => 'required|string|max:150',
            'catatan' => 'nullable|string|max:500',
        ]);

        $shipment->update(['status' => $data['status']]);

        TrackingLog::create([
            'paket_id' => $shipment->id,
            'status' => $data['status'],
            'lokasi' => $data['lokasi'],
            'catatan' => $data['catatan'] ?: 'Status pengiriman diperbarui oleh admin.',
        ]);

        return back()->with('success', 'Status resi berhasil diperbarui.');
    }

    public function destroy(Shipment $shipment)
    {
        $shipment->delete();

        return back()->with('success', 'Data resi dihapus.');
    }
}