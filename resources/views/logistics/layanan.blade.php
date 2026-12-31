@extends('logistics.layout')
@section('title', 'Layanan')
@section('section', 'Layanan')

@section('content')
@php
    // Pilihan layanan => estimasi bawaan
    $pilihan = ['Kilat/Express' => '1-3 hari', 'Same Day' => 'hari yang sama',
        'Reguler' => '2-7 hari', 'Ekonomi' => '5-14 hari'];
    $pilihanHarga = [6000, 9000, 10000, 14000, 18000, 25000, 35000];
    $rp = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $ikon = ['reguler' => ['package', 'bg-blue-100 text-blue-700'], 'kilat/express' => ['zap', 'bg-amber-100 text-amber-700'], 'kilat' => ['zap', 'bg-amber-100 text-amber-700'],
        'same day' => ['clock', 'bg-purple-100 text-purple-700'], 
        'ekonomi' => ['wallet', 'bg-emerald-100 text-emerald-700'], 'kargo' => ['truck', 'bg-red-100 text-red-700']];
@endphp

<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <div>
        <h1 class="text-2xl font-extrabold">Layanan</h1>
        <p class="text-sm text-slate-500">Atur jenis pengiriman, tarif per kg, dan estimasi sampai.</p>
    </div>
    <button type="button" class="btn btn-red" data-tambah><i data-lucide="plus" class="w-4 h-4"></i>Tambah layanan</button>
</div>

<div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    @foreach($layanan as $item)
        @php([$nama, $warna] = $ikon[strtolower($item->jenis)] ?? ['box', 'bg-slate-100 text-slate-600'])
        <div class="card p-5">
            <div class="flex items-center gap-3">
                <span class="w-10 h-10 rounded-xl grid place-items-center {{ $warna }}"><i data-lucide="{{ $nama }}" class="w-5 h-5"></i></span>
                <b>{{ $item->jenis }}</b>
            </div>
            <p class="mt-4 text-2xl font-extrabold">{{ $rp($item->harga_perkg) }}<span class="text-sm font-medium text-slate-400"> /kg</span></p>
            <p class="mt-1 text-sm text-slate-500">Sampai dalam {{ $item->estimasi }}</p>
        </div>
    @endforeach
</div>

<div class="grid xl:grid-cols-3 gap-5 items-start">
    <div class="card xl:col-span-2 overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 p-4 border-b border-slate-100">
            <h2 class="font-bold">Daftar tarif <span class="badge badge-blue">{{ $layanan->count() }} layanan</span></h2>
            <div class="w-full sm:w-64"><input id="cari" type="search" class="field" placeholder="Cari jenis layanan" aria-label="Cari jenis layanan"></div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="table-head">
                    <tr><th class="px-4 py-3">Jenis</th><th class="px-4 py-3">Harga per kg</th><th class="px-4 py-3">Estimasi</th><th class="px-4 py-3 text-right">Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($layanan as $item)
                        <tr class="baris border-t border-slate-100 hover:bg-slate-50" data-jenis="{{ strtolower($item->jenis) }}">
                            <td class="px-4 py-4 font-semibold">{{ $item->jenis }}</td>
                            <td class="px-4 py-4">{{ $rp($item->harga_perkg) }}</td>
                            <td class="px-4 py-4">{{ $item->estimasi }}</td>
                            <td class="px-4 py-4 text-right whitespace-nowrap">
                                <button type="button" class="font-semibold text-blue-600 hover:underline cursor-pointer" data-edit
                                    data-id="{{ $item->layanan_id }}" data-jenis="{{ $item->jenis }}"
                                    data-harga="{{ $item->harga_perkg }}" data-estimasi="{{ $item->estimasi }}">Edit</button>
                                <button type="button" class="ml-4 font-semibold text-red-600 hover:underline cursor-pointer" data-hapus
                                    data-url="{{ route('admin.layanan.destroy', $item) }}" data-jenis="{{ $item->jenis }}">Hapus</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-10 text-center text-slate-500">Belum ada layanan. Klik "Tambah layanan" untuk mengisi.</td></tr>
                    @endforelse
                    <tr id="kosong" class="hidden"><td colspan="4" class="px-4 py-10 text-center text-slate-500">Layanan tidak ditemukan.</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card p-5">
        <h2 class="font-bold flex items-center gap-2"><i data-lucide="calculator" class="w-4 h-4 text-red-600"></i>Cek ongkir</h2>
        <label class="block mt-4 text-sm font-medium">Layanan
            <select id="k-layanan" class="field mt-1">
                @foreach($layanan as $item)
                    <option value="{{ $item->harga_perkg }}" data-estimasi="{{ $item->estimasi }}">{{ $item->jenis }}</option>
                @endforeach
            </select>
        </label>
        <label class="block mt-3 text-sm font-medium">Berat (kg)
            <input id="k-berat" type="number" min="0" step="0.1" value="1" class="field mt-1">
        </label>
        <div class="mt-4 rounded-xl bg-red-600 text-white p-4" aria-live="polite">
            <p class="text-sm text-red-100">Total ongkir</p>
            <p id="k-total" class="text-3xl font-extrabold">Rp 0</p>
            <p id="k-estimasi" class="text-sm text-red-100 mt-1"></p>
        </div>
    </div>
</div>

<dialog id="dlg-form" class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl p-0 backdrop:bg-slate-900/50">
    <form id="form-layanan" method="POST" action="{{ route('admin.layanan.store') }}" class="p-6 space-y-4">
        @csrf
        <input type="hidden" name="_method" id="f-method" value="{{ old('_method', 'POST') }}">
        <input type="hidden" name="edit_id" id="f-id" value="{{ old('edit_id') }}">
        <h3 id="f-judul" class="text-lg font-bold">Tambah layanan</h3>
        @if($errors->any())
            <p class="rounded-xl bg-red-50 px-3 py-2 text-sm text-red-700">{{ $errors->first() }}</p>
        @endif
        <label class="block text-sm font-medium">Jenis layanan
            <select id="f-pilih" class="field mt-1" required>
                <option value="">Pilih layanan</option>
                @foreach($pilihan as $nama => $estimasi)
                    <option value="{{ $nama }}" data-estimasi="{{ $estimasi }}">{{ $nama }}</option>
                @endforeach
            </select>
            <input type="hidden" name="jenis" id="f-jenis" value="{{ old('jenis') }}">
        </label>
        <div class="text-sm font-medium">
            <label for="f-pilih-harga">Harga per kg</label>
            <select id="f-pilih-harga" class="field mt-1" required>
                <option value="">Pilih harga</option>
                @foreach($pilihanHarga as $harga)
                    <option value="{{ $harga }}">{{ $rp($harga) }}</option>
                @endforeach
                <option value="lain">Lainnya (ketik sendiri)</option>
            </select>
            <input name="harga_perkg" id="f-harga" type="number" min="1" max="10000000" class="field mt-2 hidden" value="{{ old('harga_perkg') }}" placeholder="Ketik harga, contoh: 12000" aria-label="Harga per kg lainnya">
        </div>
        <label class="block text-sm font-medium">Estimasi sampai
            <input name="estimasi" id="f-estimasi" class="field mt-1" maxlength="50" required value="{{ old('estimasi') }}" placeholder="Contoh: 2-4 hari">
        </label>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" class="btn btn-light" data-tutup>Batal</button>
            <button type="submit" class="btn btn-red">Simpan layanan</button>
        </div>
    </form>
</dialog>

<dialog id="dlg-hapus" class="m-auto w-[calc(100%-2rem)] max-w-sm rounded-2xl p-0 backdrop:bg-slate-900/50">
    <form id="form-hapus" method="POST" class="p-6">
        @csrf
        @method('DELETE')
        <h3 class="text-lg font-bold">Hapus layanan?</h3>
        <p class="mt-2 text-sm text-slate-600">Layanan <b id="h-jenis"></b> akan dihapus permanen.</p>
        <div class="flex justify-end gap-2 mt-5">
            <button type="button" class="btn btn-light" data-tutup>Batal</button>
            <button type="submit" class="btn btn-red">Hapus layanan</button>
        </div>
    </form>
</dialog>
@endsection

@push('scripts')
<script>
(() => {
    const $ = id => document.getElementById(id);
    const dlg = $('dlg-form'), form = $('form-layanan');
    const baseUrl = @json(route('admin.layanan'));

    const mode = id => {
        form.action = id ? `${baseUrl}/${id}` : baseUrl;
        $('f-method').value = id ? 'PUT' : 'POST';
        $('f-id').value = id || '';
        $('f-judul').textContent = id ? 'Edit layanan' : 'Tambah layanan';
    };
    const pilih = $('f-pilih'), nama = $('f-jenis');
    // Samakan dropdown dengan nama layanan yang sedang diisi/diedit
    const cocokkan = jenis => {
        pilih.querySelector('[data-lama]')?.remove();
        if (jenis && ![...pilih.options].some(o => o.value === jenis)) {
            const lama = new Option(jenis, jenis);
            lama.dataset.lama = '';
            pilih.add(lama);
        }
        const ada = [...pilih.options].some(o => o.value === jenis);
        pilih.value = ada ? jenis : '';
    };
    pilih.onchange = () => {
        nama.value = pilih.value;
        const estimasi = pilih.selectedOptions[0].dataset.estimasi;
        if (estimasi) $('f-estimasi').value = estimasi;
    };
    const pilihHarga = $('f-pilih-harga'), harga = $('f-harga');
    const tampilHarga = () => {
        const lain = pilihHarga.value === 'lain';
        harga.classList.toggle('hidden', !lain);
        harga.required = lain;
    };
    // Harga di luar daftar otomatis masuk ke "Lainnya"
    const cocokkanHarga = nilai => {
        const ada = [...pilihHarga.options].some(o => o.value === String(nilai));
        pilihHarga.value = nilai === '' ? '' : (ada ? String(nilai) : 'lain');
        tampilHarga();
    };
    pilihHarga.onchange = () => {
        harga.value = ['', 'lain'].includes(pilihHarga.value) ? '' : pilihHarga.value;
        tampilHarga();
    };
    const isi = (jenis = '', harga = '', estimasi = '') => {
        $('f-jenis').value = jenis;
        $('f-harga').value = harga;
        $('f-estimasi').value = estimasi;
        cocokkan(jenis);
        cocokkanHarga(harga);
    };

    document.querySelector('[data-tambah]').onclick = () => { mode(); isi(); dlg.showModal(); };
    document.querySelectorAll('[data-edit]').forEach(b => b.onclick = () => {
        mode(b.dataset.id);
        isi(b.dataset.jenis, b.dataset.harga, b.dataset.estimasi);
        dlg.showModal();
    });
    document.querySelectorAll('[data-hapus]').forEach(b => b.onclick = () => {
        $('form-hapus').action = b.dataset.url;
        $('h-jenis').textContent = b.dataset.jenis;
        $('dlg-hapus').showModal();
    });
    document.querySelectorAll('[data-tutup]').forEach(b => b.onclick = () => b.closest('dialog').close());

    $('cari').oninput = e => {
        const q = e.target.value.trim().toLowerCase();
        const rows = [...document.querySelectorAll('.baris')];
        rows.forEach(r => r.classList.toggle('hidden', !r.dataset.jenis.includes(q)));
        $('kosong').classList.toggle('hidden', !rows.length || rows.some(r => !r.classList.contains('hidden')));
    };

    const hitung = () => {
        const opt = $('k-layanan').selectedOptions[0];
        const berat = Math.max(0, parseFloat($('k-berat').value) || 0);
        $('k-total').textContent = 'Rp ' + Math.round(berat * (opt ? opt.value : 0)).toLocaleString('id-ID');
        $('k-estimasi').textContent = opt ? 'Estimasi sampai ' + opt.dataset.estimasi : 'Tambahkan layanan terlebih dahulu';
    };
    $('k-layanan').onchange = $('k-berat').oninput = hitung;
    hitung();

    @if($errors->any())
        // Buka lagi form beserta isian terakhir bila validasi gagal
        mode($('f-id').value);
        cocokkan(nama.value);
        cocokkanHarga(harga.value);
        dlg.showModal();
    @endif
})();
</script>
@endpush
