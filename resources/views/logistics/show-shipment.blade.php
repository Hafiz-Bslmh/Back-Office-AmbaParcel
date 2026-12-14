@extends('logistics.layout')
@section('title', 'Detail Resi ' . $shipment->no_resi)
@section('section', 'Detail Resi')
@section('content')
<div class="mb-5">
    <a href="{{ route('admin.shipments') }}" class="text-sm text-red-600 font-bold">← Kembali ke Data Resi</a>
    <h1 class="text-2xl font-extrabold mt-3">Detail Pengiriman</h1>
    <p class="font-mono text-slate-500">{{ $shipment->no_resi }}</p>
</div>

<div class="grid lg:grid-cols-3 gap-5">
    <div class="lg:col-span-2 space-y-5">
        <div class="card p-5">
            <h2 class="font-bold mb-4">Informasi Paket</h2>
            <div class="grid sm:grid-cols-2 gap-4 text-sm">
                <div>
                    <div class="text-xs text-slate-400">Pengirim</div>
                    <b>{{ $shipment->nama_pengirim }}</b>
                    <div class="text-slate-500">{{ $shipment->kota_pengirim }}</div>
                </div>
                <div>
                    <div class="text-xs text-slate-400">Penerima</div>
                    <b>{{ $shipment->nama_penerima }}</b>
                    <div class="text-slate-500">{{ $shipment->kota_penerima }} — {{ $shipment->alamat_penerima }}</div>
                </div>
                <div>
                    <div class="text-xs text-slate-400">Layanan / Berat</div>
                    <b>{{ $shipment->layanan }} / {{ $shipment->berat }} Kg</b>
                </div>
                <div>
                    <div class="text-xs text-slate-400">Ongkir / COD</div>
                    <b>Rp {{ number_format($shipment->ongkir, 0, ',', '.') }}</b>
                    / {{ $shipment->cod ? 'Rp ' . number_format($shipment->nominal_cod, 0, ',', '.') : 'Non-COD' }}
                </div>
                <div>
                    <div class="text-xs text-slate-400">Kurir</div>
                    <b>{{ $shipment->courier?->nama ?? 'Belum ditugaskan' }}</b>
                </div>
                <div>
                    <div class="text-xs text-slate-400">Status</div>
                    <span class="badge badge-amber">{{ str_replace('_', ' ', $shipment->status) }}</span>
                </div>
            </div>
        </div>

        <div class="card p-5">
            <h2 class="font-bold mb-4">Riwayat Pergerakan Paket</h2>
            <div class="space-y-4 border-l-2 border-slate-200 ml-2 pl-5">
                @forelse($shipment->logs as $log)
                    <div class="relative">
                        <span class="absolute -left-[27px] top-1 w-3 h-3 rounded-full bg-red-600 ring-4 ring-rose-100"></span>
                        <b class="text-sm">{{ str_replace('_', ' ', $log->status) }}</b>
                        <div class="text-xs text-slate-400">{{ $log->lokasi }} • {{ $log->created_at->format('d M Y H:i') }}</div>
                        <p class="text-sm text-slate-600 mt-1">{{ $log->catatan }}</p>
                    </div>
                @empty
                    <p class="text-sm text-slate-400">Belum ada riwayat tracking.</p>
                @endforelse
            </div>
        </div>
    </div>

    <div class="card p-5 h-fit">
        <h2 class="font-bold mb-4">Perbarui Status Tracking</h2>
        <form method="POST" action="{{ route('admin.shipments.status', $shipment) }}" class="space-y-3">
            @csrf @method('PATCH')
            <div>
                <label class="text-xs font-bold">Status Baru</label>
                <select name="status" class="field">
                    @foreach(['TIBA_DI_HUB' => 'Tiba di Hub / Gateway', 'SEDANG_DIKIRIM' => 'Sedang Dikirim Kurir', 'TERKIRIM' => 'Terkirim (Selesai)', 'KENDALA' => 'Kendala / Retur'] as $key => $val)
                        <option value="{{ $key }}" @selected($shipment->status === $key)>{{ $val }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs font-bold">Lokasi</label>
                <input name="lokasi" class="field" placeholder="Contoh: Hub Jakarta Utara" required>
            </div>
            <div>
                <label class="text-xs font-bold">Catatan</label>
                <textarea name="catatan" class="field" rows="3" placeholder="Catatan status pengiriman"></textarea>
            </div>
            <button class="btn btn-red w-full justify-center">Simpan Status & Log</button>
        </form>
    </div>
</div>
@endsection