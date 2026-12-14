@extends('logistics.layout')
@section('title', 'Data Paket & Resi')
@section('section', 'Data Paket & Resi')
@section('content')
<div class="flex flex-col md:flex-row justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold">Data Paket & Manajemen Resi</h1>
        <p class="text-sm text-slate-500 mt-1">Kelola resi, layanan, biaya, kurir, dan status pengiriman.</p>
    </div>
    <button data-modal-target="shipment-modal" data-modal-toggle="shipment-modal" class="btn btn-red">＋ Buat Resi Baru</button>
</div>

<div class="card p-4 mb-5">
    <form class="flex flex-col sm:flex-row gap-3">
        <input name="q" value="{{ request('q') }}" class="field sm:max-w-sm" placeholder="Cari nomor resi / pengirim / penerima">
        <select name="status" class="field sm:max-w-xs">
            <option value="ALL">Semua Status</option>
            @foreach(['SEDANG_DIKIRIM', 'TIBA_DI_HUB', 'TERKIRIM', 'KENDALA'] as $st)
                <option value="{{ $st }}" @selected(request('status') === $st)>{{ str_replace('_', ' ', $st) }}</option>
            @endforeach
        </select>
        <button class="btn btn-light">Filter</button>
        <a href="{{ route('admin.shipments') }}" class="btn btn-light">Reset</a>
    </form>
</div>

<div class="card overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="table-head">
                <tr>
                    <th class="p-4">No. Resi & Wilayah</th>
                    <th class="p-4">Pengirim / Penerima</th>
                    <th class="p-4">Berat & Ongkir</th>
                    <th class="p-4">COD</th>
                    <th class="p-4">Kurir</th>
                    <th class="p-4">Status</th>
                    <th class="p-4">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($shipments as $s)
                    <tr>
                        <td class="p-4">
                            <b class="font-mono">{{ $s->no_resi }}</b>
                            <div class="text-xs text-slate-400 mt-1">{{ $s->wilayah }}</div>
                        </td>
                        <td class="p-4">{{ $s->nama_pengirim }}
                            <div class="text-xs text-slate-400">ke {{ $s->nama_penerima }}</div>
                        </td>
                        <td class="p-4">{{ $s->berat }} Kg
                            <div class="text-xs text-slate-400">Rp {{ number_format($s->ongkir, 0, ',', '.') }}</div>
                        </td>
                        <td class="p-4">{{ $s->cod ? 'Rp ' . number_format($s->nominal_cod, 0, ',', '.') : 'Non-COD' }}</td>
                        <td class="p-4">{{ $s->courier?->nama ?? '-' }}</td>
                        <td class="p-4">
                            <span class="badge {{ $s->status === 'TERKIRIM' ? 'badge-green' : ($s->status === 'KENDALA' ? 'badge-red' : 'badge-amber') }}">{{ str_replace('_', ' ', $s->status) }}</span>
                        </td>
                        <td class="p-4">
                            <a class="text-red-600 font-bold" href="{{ route('admin.shipments.show', $s) }}">Detail / Update</a>
                            <form method="POST" action="{{ route('admin.shipments.delete', $s) }}" onsubmit="return confirm('Hapus resi ini?')" class="inline">
                                @csrf @method('DELETE')
                                <button class="ml-2 text-slate-400 hover:text-red-600">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-8 text-center text-slate-400">Belum ada data paket.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-4">{{ $shipments->links() }}</div>
</div>

<div id="shipment-modal" tabindex="-1" class="hidden fixed inset-0 z-50 p-4 overflow-y-auto bg-slate-900/50">
    <div class="relative max-w-2xl mx-auto mt-10 bg-white rounded-2xl p-6">
        <div class="flex justify-between mb-5">
            <h2 class="font-extrabold text-lg">Input Paket & Buat Resi Baru</h2>
            <button data-modal-hide="shipment-modal">✕</button>
        </div>
        <form method="POST" action="{{ route('admin.shipments.store') }}" class="grid sm:grid-cols-2 gap-4">
            @csrf
            <div>
                <label class="text-xs font-bold">Wilayah Tujuan</label>
                <select name="wilayah" class="field" required>
                    @foreach(['Jabodetabek', 'Jawa Barat', 'Jawa Tengah & DIY', 'Jawa Timur', 'Luar Jawa'] as $r)
                        <option>{{ $r }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="text-xs font-bold">Layanan</label>
                <select name="layanan" class="field">
                    <option value="EZ">EZ (Reguler)</option>
                    <option value="Super">Super</option>
                    <option value="Eco">Eco</option>
                </select>
            </div>
            <div><label class="text-xs font-bold">Nama Pengirim</label><input name="nama_pengirim" class="field" required></div>
            <div><label class="text-xs font-bold">Kota Asal</label><input name="kota_pengirim" class="field" required></div>
            <div><label class="text-xs font-bold">Nama Penerima</label><input name="nama_penerima" class="field" required></div>
            <div><label class="text-xs font-bold">Kota Tujuan</label><input name="kota_penerima" class="field" required></div>
            <div class="sm:col-span-2"><label class="text-xs font-bold">Alamat Lengkap Penerima</label><input name="alamat_penerima" class="field" required></div>
            <div><label class="text-xs font-bold">Berat Paket (Kg)</label><input type="number" name="berat" min="0.1" step="0.1" value="1" class="field" required></div>
            <div>
                <label class="text-xs font-bold">Kurir</label>
                <select name="kurir_id" class="field">
                    <option value="">Belum ditugaskan</option>
                    @foreach($couriers as $c)
                        <option value="{{ $c->id }}">{{ $c->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div class="sm:col-span-2 rounded-xl bg-slate-50 p-3">
                <label class="flex gap-2 items-center text-sm font-semibold">
                    <input type="checkbox" name="cod" value="1" id="is-cod"> Aktifkan pembayaran COD
                </label>
                <div id="cod-field" class="hidden mt-3">
                    <label class="text-xs font-bold">Nominal COD (Rp)</label>
                    <input type="number" name="nominal_cod" min="1000" class="field">
                </div>
            </div>
            <div class="sm:col-span-2 flex justify-end gap-2">
                <button type="button" data-modal-hide="shipment-modal" class="btn btn-light">Batal</button>
                <button class="btn btn-red">Simpan & Terbitkan Resi</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('is-cod')?.addEventListener('change', e =>
        document.getElementById('cod-field').classList.toggle('hidden', !e.target.checked));
</script>
@endpush