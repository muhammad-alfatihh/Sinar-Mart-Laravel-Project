@extends('layouts.app')

@section('title', 'POS Penjualan Kasir')
@section('header', 'Kasir / POS Penjualan (P3 & P4)')

@section('content')
@if(! $activeShift)
    <div class="max-w-md mx-auto mt-8 shadcn-card p-8 text-center">
        <div class="w-12 h-12 rounded-full bg-amber-50 border border-amber-200 text-amber-600 flex items-center justify-center mx-auto mb-4">
            <i data-lucide="lock" class="w-6 h-6"></i>
        </div>
        <h3 class="font-semibold text-zinc-950 text-base">Shift Belum Dibuka</h3>
        <p class="text-xs text-zinc-500 mt-1 mb-5">Anda harus membuka shift kasir dan mengisi modal awal laci terlebih dahulu sebelum memproses transaksi penjualan.</p>
        <a href="{{ route('shift.index') }}" class="btn-primary">
            <i data-lucide="unlock" class="w-4 h-4"></i> Buka Shift Sekarang
        </a>
    </div>
@else
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Katalog & Pencarian Barcode -->
        <div class="lg:col-span-7 shadcn-card p-5">
            <div class="flex items-center justify-between mb-3">
                <div class="flex items-center gap-2">
                    <i data-lucide="scan-barcode" class="w-4 h-4 text-zinc-700"></i>
                    <h3 class="text-sm font-semibold text-zinc-950">Scan Barcode / Cari Barang</h3>
                </div>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-100 text-emerald-800">
                    {{ $activeShift->nama_shift }}
                </span>
            </div>

            <div class="flex gap-2 mb-4">
                <div class="relative flex-1">
                    <i data-lucide="search" class="w-4 h-4 text-zinc-400 absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="text" id="barcodeInput" autofocus placeholder="Scan barcode atau ketik kode/nama barang lalu tekan Enter..."
                           class="shadcn-input pl-9">
                </div>
                <button type="button" onclick="scanOrSearch()" class="btn-primary">
                    <i data-lucide="plus" class="w-4 h-4"></i> Tambah
                </button>
            </div>

            <div id="catalogGrid" class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 max-h-[480px] overflow-y-auto pr-1">
                @foreach($barangs as $b)
                    <button type="button"
                            data-kode="{{ $b->kode }}"
                            data-nama="{{ $b->nama }}"
                            data-harga="{{ $b->harga_jual }}"
                            data-stok="{{ $b->stok }}"
                            onclick="addToCart('{{ $b->kode }}', '{{ addslashes($b->nama) }}', {{ $b->harga_jual }}, {{ $b->stok }})"
                            class="catalog-item text-left p-3.5 rounded-lg border border-zinc-200 hover:border-zinc-900 hover:bg-zinc-50 transition flex items-center justify-between">
                        <div>
                            <div class="text-[11px] font-mono text-zinc-400">{{ $b->kode }}</div>
                            <div class="font-semibold text-sm text-zinc-950">{{ $b->nama }}</div>
                            <div class="text-xs text-zinc-500 mt-0.5">Stok: <strong class="{{ $b->stok <= $b->stok_minimum ? 'text-red-600' : 'text-emerald-700' }}">{{ $b->stok }}</strong> {{ $b->satuan }}</div>
                        </div>
                        <div class="text-right">
                            <div class="font-bold text-zinc-950 text-sm">Rp{{ number_format($b->harga_jual, 0, ',', '.') }}</div>
                            <span class="text-[11px] text-zinc-500">Tambah</span>
                        </div>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Keranjang & Pembayaran -->
        <div class="lg:col-span-5 shadcn-card p-5 flex flex-col">
            <div class="flex items-center gap-2 mb-3">
                <i data-lucide="shopping-cart" class="w-4 h-4 text-zinc-700"></i>
                <h3 class="text-sm font-semibold text-zinc-950">Keranjang Belanja</h3>
            </div>

            <div id="posAlert" class="hidden mb-3 p-3 rounded-md border border-red-200 bg-red-50 text-red-800 text-xs"></div>

            <div class="overflow-x-auto flex-1 border border-zinc-200 rounded-lg">
                <table class="w-full text-xs text-left">
                    <thead class="bg-zinc-50 text-zinc-500 border-b border-zinc-200">
                        <tr>
                            <th class="px-2.5 py-2 font-medium">Barang</th>
                            <th class="px-2.5 py-2 font-medium text-center">Qty</th>
                            <th class="px-2.5 py-2 font-medium text-right">Subtotal</th>
                            <th class="px-2.5 py-2"></th>
                        </tr>
                    </thead>
                    <tbody id="cartBody" class="divide-y divide-zinc-100">
                        <tr><td colspan="4" class="p-6 text-center text-zinc-400">Keranjang masih kosong.</td></tr>
                    </tbody>
                </table>
            </div>

            <form id="posForm" method="POST" action="{{ route('pos.store') }}" class="mt-4 pt-4 border-t border-zinc-200 space-y-3">
                @csrf
                <input type="hidden" name="kunci_idempoten" id="kunciIdempoten">
                <div id="hiddenItemsContainer"></div>

                <div class="space-y-1.5 text-sm">
                    <div class="flex justify-between text-zinc-600">
                        <span>Subtotal</span>
                        <span id="subtotalText">Rp0</span>
                    </div>
                    <div class="flex justify-between text-emerald-700">
                        <span>Diskon Otomatis (5% &gt; Rp100.000)</span>
                        <span id="diskonText">-Rp0</span>
                    </div>
                    @if(auth()->user()->isPemilik())
                        <div class="flex items-center justify-between gap-2 text-xs text-zinc-700 pt-1">
                            <span>Diskon Manual Pemilik (Rp):</span>
                            <input type="number" name="diskon_manual" id="diskonManual" value="0" min="0" oninput="renderCart()"
                                   class="shadcn-input w-28 py-1 px-2 text-right text-xs">
                        </div>
                    @else
                        <div class="text-[11px] text-zinc-400">Diskon manual lainnya terkunci (khusus Pemilik &mdash; Aturan 3).</div>
                    @endif
                    <div class="flex justify-between text-base font-bold text-zinc-950 pt-2 border-t border-zinc-200">
                        <span>TOTAL TAGIHAN</span>
                        <span id="totalText">Rp0</span>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3 pt-1">
                    <div class="space-y-1">
                        <label class="block text-xs font-medium text-zinc-900">Metode Bayar</label>
                        <select name="metode_bayar" id="metodeBayar" onchange="toggleMetode()" class="shadcn-input">
                            <option value="tunai">Tunai</option>
                            <option value="qris">QRIS</option>
                            <option value="transfer">Transfer Bank</option>
                        </select>
                    </div>
                    <div id="tunaiWrap" class="space-y-1">
                        <label class="block text-xs font-medium text-zinc-900">Uang Diterima (Rp)</label>
                        <input type="number" name="nominal_bayar" id="nominalBayar" min="0" oninput="updateKembalian()" placeholder="0"
                               class="shadcn-input font-semibold">
                    </div>
                    <div id="refWrap" class="hidden space-y-1">
                        <label class="block text-xs font-medium text-zinc-900">No Referensi / Bukti *</label>
                        <input type="text" name="no_referensi" id="noReferensi" placeholder="Contoh: QRIS-20261205-01" class="shadcn-input">
                    </div>
                </div>

                <div id="kembalianBox" class="p-3 rounded-lg bg-zinc-100 border border-zinc-200 flex justify-between text-sm font-semibold">
                    <span class="text-zinc-700">Kembalian</span>
                    <span id="kembalianText" class="text-emerald-700">Rp0</span>
                </div>

                <button type="submit" id="btnBayar" class="w-full btn-primary py-2.5">
                    <i data-lucide="credit-card" class="w-4 h-4"></i> Proses Pembayaran & Cetak Struk
                </button>
            </form>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    const cart = [];
    const formatRp = n => 'Rp' + Number(n || 0).toLocaleString('id-ID');

    function showPosAlert(msg) {
        const el = document.getElementById('posAlert');
        if (!el) return;
        el.textContent = msg;
        el.classList.remove('hidden');
        setTimeout(() => el.classList.add('hidden'), 5000);
    }

    function generateUuid() {
        return 'IDEMP-' + Date.now() + '-' + Math.random().toString(36).substring(2, 10);
    }

    if (document.getElementById('kunciIdempoten')) {
        document.getElementById('kunciIdempoten').value = generateUuid();
    }

    function addToCart(kode, nama, harga, stok) {
        const existing = cart.find(i => i.kode === kode);
        if (existing) {
            if (existing.jumlah + 1 > stok) {
                showPosAlert('Jumlah melebihi stok yang tersedia (' + nama + ': stok ' + stok + ').');
                return;
            }
            existing.jumlah += 1;
        } else {
            if (stok < 1) {
                showPosAlert('Stok ' + nama + ' habis (0).');
                return;
            }
            cart.push({ kode, nama, harga, stok, jumlah: 1 });
        }
        renderCart();
    }

    function updateQty(index, newQty) {
        const qty = parseInt(newQty, 10);
        if (isNaN(qty) || qty < 1) {
            cart.splice(index, 1);
            renderCart();
            return;
        }
        if (qty > cart[index].stok) {
            showPosAlert('Jumlah melebihi stok yang tersedia (' + cart[index].nama + ': stok ' + cart[index].stok + ').');
            renderCart();
            return;
        }
        cart[index].jumlah = qty;
        renderCart();
    }

    function removeItem(index) {
        cart.splice(index, 1);
        renderCart();
    }

    let currentTotal = 0;

    function renderCart() {
        const tbody = document.getElementById('cartBody');
        const hiddenContainer = document.getElementById('hiddenItemsContainer');
        if (!tbody) return;

        if (cart.length === 0) {
            tbody.innerHTML = '<tr><td colspan="4" class="p-6 text-center text-zinc-400">Keranjang masih kosong.</td></tr>';
            hiddenContainer.innerHTML = '';
        } else {
            tbody.innerHTML = cart.map((item, idx) => `
                <tr>
                    <td class="px-2.5 py-2">
                        <div class="font-semibold text-zinc-900">${item.nama}</div>
                        <div class="text-[11px] text-zinc-400 font-mono">${item.kode} &bull; ${formatRp(item.harga)}</div>
                    </td>
                    <td class="px-2.5 py-2 text-center">
                        <input type="number" min="1" max="${item.stok}" value="${item.jumlah}"
                               onchange="updateQty(${idx}, this.value)"
                               class="w-14 px-1.5 py-1 border border-zinc-200 rounded text-center text-xs">
                    </td>
                    <td class="px-2.5 py-2 text-right font-semibold text-zinc-900">${formatRp(item.harga * item.jumlah)}</td>
                    <td class="px-2.5 py-2 text-right">
                        <button type="button" onclick="removeItem(${idx})" class="text-zinc-400 hover:text-red-600 font-semibold text-sm">&times;</button>
                    </td>
                </tr>
            `).join('');

            hiddenContainer.innerHTML = cart.map((item, idx) => `
                <input type="hidden" name="items[${idx}][kode_barang]" value="${item.kode}">
                <input type="hidden" name="items[${idx}][jumlah]" value="${item.jumlah}">
            `).join('');
        }

        const subtotal = cart.reduce((sum, i) => sum + (i.harga * i.jumlah), 0);
        const diskonAuto = subtotal > 100000 ? Math.round(subtotal * 0.05) : 0;
        const diskonManualEl = document.getElementById('diskonManual');
        const diskonManual = diskonManualEl ? Math.max(0, parseInt(diskonManualEl.value || 0, 10)) : 0;
        const totalDiskon = Math.min(subtotal, diskonAuto + diskonManual);
        currentTotal = subtotal - totalDiskon;

        document.getElementById('subtotalText').textContent = formatRp(subtotal);
        document.getElementById('diskonText').textContent = '-' + formatRp(totalDiskon);
        document.getElementById('totalText').textContent = formatRp(currentTotal);
        updateKembalian();
    }

    function toggleMetode() {
        const m = document.getElementById('metodeBayar').value;
        document.getElementById('tunaiWrap').classList.toggle('hidden', m !== 'tunai');
        document.getElementById('refWrap').classList.toggle('hidden', m === 'tunai');
        document.getElementById('kembalianBox').classList.toggle('hidden', m !== 'tunai');
    }

    function updateKembalian() {
        const bayar = parseInt(document.getElementById('nominalBayar')?.value || 0, 10);
        const kembali = bayar - currentTotal;
        const el = document.getElementById('kembalianText');
        if (!el) return;
        if (kembali < 0) {
            el.textContent = 'Kurang ' + formatRp(Math.abs(kembali));
            el.className = 'text-red-600';
        } else {
            el.textContent = formatRp(kembali);
            el.className = 'text-emerald-700';
        }
    }

    function scanOrSearch() {
        const input = document.getElementById('barcodeInput');
        const q = (input.value || '').trim().toLowerCase();
        const items = document.querySelectorAll('.catalog-item');
        let exactMatch = null;
        items.forEach(btn => {
            const kode = btn.dataset.kode.toLowerCase();
            const nama = btn.dataset.nama.toLowerCase();
            const match = q === '' || kode.includes(q) || nama.includes(q);
            btn.classList.toggle('hidden', !match);
            if (kode === q) exactMatch = btn;
        });
        if (exactMatch) {
            exactMatch.click();
            input.value = '';
            items.forEach(b => b.classList.remove('hidden'));
        }
    }

    const barcodeInput = document.getElementById('barcodeInput');
    if (barcodeInput) {
        barcodeInput.addEventListener('input', scanOrSearch);
        barcodeInput.addEventListener('keydown', e => {
            if (e.key === 'Enter') {
                e.preventDefault();
                scanOrSearch();
            }
        });
    }

    const posForm = document.getElementById('posForm');
    if (posForm) {
        posForm.addEventListener('submit', e => {
            if (cart.length === 0) {
                e.preventDefault();
                showPosAlert('Tambahkan minimal satu barang ke keranjang terlebih dahulu.');
                return;
            }
            const metode = document.getElementById('metodeBayar').value;
            if (metode === 'tunai') {
                const bayar = parseInt(document.getElementById('nominalBayar').value || 0, 10);
                if (bayar < currentTotal) {
                    e.preventDefault();
                    showPosAlert('Pembayaran tunai kurang dari total belanja (' + formatRp(currentTotal) + ').');
                }
            }
        });
    }
</script>
@endpush
