@extends('layouts.kasir')

@section('content')
    <style>
        #product-list::-webkit-scrollbar,
        #cart-list::-webkit-scrollbar {
            width: 6px;
        }

        #product-list::-webkit-scrollbar-thumb,
        #cart-list::-webkit-scrollbar-thumb {
            background: #cbd5f5;
            border-radius: 10px;
        }
    </style>
    <div class="flex justify-between items-center px-6 py-4 bg-white border-b">
        <div>
            <h1 class="text-3xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">Point
                of Sale</h1>
            <p class="text-gray-600 mt-1">Kelola transaksi penjualan dengan mudah</p>
        </div>
        <div class="flex items-center space-x-4">
            <div class="bg-white/80 backdrop-blur-sm rounded-2xl px-4 py-2 shadow-lg">
                <span class="text-sm text-gray-600">Tanggal:</span>
                <span class="font-semibold text-gray-800">{{ date('d/m/Y') }}</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-12 gap-6 p-6 h-[calc(100vh-140px)]">

        {{-- PRODUK --}}
        <div class="col-span-8 bg-white/80 backdrop-blur-lg p-6 rounded-3xl shadow-xl border border-white/20 flex flex-col">
            <div class="mb-6">
                <div class="relative">
                    <input type="text" id="search-product" placeholder="🔍 Cari nama barang / scan barcode..."
                        class="w-full px-6 py-4 pl-12 border-0 rounded-2xl bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:bg-white transition-all duration-300 shadow-lg text-lg" />
                    <svg class="w-6 h-6 absolute left-4 top-4 text-gray-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
            </div>

            <div class="grid grid-cols-4 gap-4 overflow-y-auto pr-2" id="product-list">
                @foreach ($barangs as $barang)
                    @php
                        $diskon = floatval($barang->diskon);
                        $hargaAkhir = $barang->harga_jual;
                        if ($diskon > 0) {
                            $hargaAkhir = round($hargaAkhir * (1 - $diskon / 100));
                        }
                    @endphp
                    <div class="p-6 border border-gray-200 rounded-2xl hover:shadow-2xl hover:border-blue-300 cursor-pointer product-card transition-all duration-300 transform hover:-translate-y-2 bg-gradient-to-br from-white to-gray-50"
                        data-id="{{ $barang->id_barang }}" data-nama="{{ strtolower($barang->nama_barang) }}"
                        data-barcode="{{ $barang->barcode }}" data-harga="{{ $barang->harga_jual }}"
                        data-diskon="{{ $diskon }}" data-stok="{{ $barang->stok }}">

                        @if ($diskon > 0)
                            <div
                                class="absolute top-3 right-3 bg-red-500 text-white text-xs px-2 py-1 rounded-lg font-semibold">
                                -{{ $diskon }}%
                            </div>
                        @endif

                        <div
                            class="w-12 h-12 bg-gradient-to-r from-blue-500 to-purple-600 rounded-xl flex items-center justify-center mb-3">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4">
                                </path>
                            </svg>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2 line-clamp-2">
                            {{ $barang->nama_barang }}</h4>
                        <div class="mb-2">
                            @if ($diskon > 0)
                                <p class="text-sm text-gray-400 line-through">Rp {{ number_format($barang->harga_jual) }}
                                </p>
                            @endif
                            <p class="text-lg font-bold text-blue-600">
                                Rp {{ number_format($hargaAkhir) }}
                                @if ($diskon > 0)
                                    <span class="text-xs text-red-500 ml-1">(-{{ $diskon }}%)</span>
                                @endif
                            </p>
                        </div>
                        <div class="flex items-center justify-between">
                            <p class="text-sm text-gray-500">
                                Stok: <span
                                    class="font-semibold {{ $barang->stok < 10 ? 'text-red-500' : 'text-green-600' }}">{{ $barang->stok }}</span>
                            </p>
                            <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- KERANJANG --}}
        <div
            class="col-span-4 bg-white/80 backdrop-blur-lg rounded-3xl shadow-xl p-6 flex flex-col border border-white/20 h-full">
            <div class="flex items-center mb-6">
                <div
                    class="w-12 h-12 bg-gradient-to-r from-green-500 to-teal-600 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0l-1.1 5H19M7 13l-1.1 5M7 13l1.1-5m8.9 5L17 8m0 0l1.1 5M9 21a2 2 0 100-4 2 2 0 000 4zm6 0a2 2 0 100-4 2 2 0 000 4z">
                        </path>
                    </svg>
                </div>
                <div>
                    <h2 class="text-xl font-bold text-gray-800">Keranjang Belanja</h2>
                    <p class="text-sm text-gray-500">{{ count($barangs) }} produk tersedia</p>
                </div>
            </div>

            <div id="cart-list" class="flex-1 overflow-y-auto text-sm mb-4 bg-gray-50/50 rounded-2xl p-4"> </div>

            <div class="space-y-4">
                <div class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-2xl p-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Jenis Transaksi</label>
                    <select id="jenis_transaksi"
                        class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200 bg-white">
                        <option value="tunai">💰 Tunai</option>
                        <option value="kredit">💳 Kredit</option>
                    </select>
                </div>

                <div class="bg-gradient-to-r from-green-50 to-teal-50 rounded-2xl p-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Cara Bayar</label>
                    <select id="cara_bayar"
                        class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 bg-white">
                        <option value="cash">💵 Cash</option>
                        <option value="transfer">🏦 Transfer</option>
                        <option value="qris">📱 QRIS</option>
                    </select>
                </div>

                {{-- INPUT BAYAR (HANYA CASH + TUNAI) --}}
                <div id="bayar-wrapper" class="hidden bg-gradient-to-r from-yellow-50 to-orange-50 rounded-2xl p-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Uang Bayar (Cash)</label>
                    <input type="number" id="bayar-input"
                        class="w-full px-4 py-2 border border-gray-200 rounded-xl focus:ring-2 focus:ring-yellow-500 focus:border-transparent transition-all duration-200 bg-white"
                        placeholder="Masukkan jumlah uang">
                    <p class="text-xs text-red-500 mt-2 hidden" id="bayar-error">Uang bayar kurang dari total</p>
                </div>

                <div class="bg-gradient-to-r from-gray-800 to-gray-900 rounded-2xl p-6 text-white">
                    <div class="flex justify-between items-center text-xl font-bold">
                        <span>Total</span>
                        <span id="total-harga" class="text-2xl">Rp 0</span>
                    </div>
                </div>

                <button id="btn-proses"
                    class="w-full bg-gradient-to-r from-green-500 to-teal-600 text-white py-4 rounded-2xl hover:from-green-600 hover:to-teal-700 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1 font-semibold text-lg">
                    <span class="flex items-center justify-center">
                        <svg class="w-6 h-6 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Bayar (F9)
                    </span>
                </button>
            </div>

        </div>
    </div>

    {{-- MODAL KONFIRMASI --}}
    <div id="modalPelanggan" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 backdrop-blur-sm">
        <div class="bg-white w-full max-w-md rounded-2xl shadow-xl p-6">

            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold">Konfirmasi Transaksi</h3>
                <button id="btn-close-modal">✕</button>
            </div>

            <div class="bg-gray-50 rounded-xl p-4 mb-4">
                <div class="flex justify-between text-sm">
                    <span>Total</span>
                    <span id="modal-total"></span>
                </div>
                <div class="flex justify-between text-sm">
                    <span>Bayar</span>
                    <span id="modal-bayar"></span>
                </div>
                <div class="flex justify-between font-bold border-t pt-2">
                    <span>Kembalian</span>
                    <span id="modal-kembalian"></span>
                </div>
            </div>

            <div class="max-h-40 overflow-y-auto mb-4 border rounded-xl p-3 text-sm">
                <div id="modal-cart-preview"></div>
            </div>

            <select id="select-pelanggan" class="w-full mb-4">
                <option value="">-- Pilih Pelanggan --</option>
                @foreach ($pelanggans as $pelanggan)
                    <option value="{{ $pelanggan->id_pelanggan }}">
                        {{ $pelanggan->nama_pelanggan }}
                    </option>
                @endforeach
            </select>

            <div class="flex justify-end gap-2 mt-2">
                <button id="btn-batal" class="px-4 py-2 bg-gray-200 rounded-xl">Batal</button>
                <button id="btn-lanjut" class="px-4 py-2 bg-slate-900 text-white rounded-xl">
                    Simpan & Cetak (F10)
                </button>
            </div>
        </div>
    </div>

    <audio id="beep-sound" preload="auto">
        <source src="https://assets.mixkit.co/sfx/preview/mixkit-select-click-1109.mp3">
    </audio>
@endsection

@section('scripts')
    <script>
        $(document).on('keydown', function(e) {

            // F9 = Proses Bayar
            if (e.key === 'F9') {
                e.preventDefault();
                $('#btn-proses').click();
            }

            // F10 = Simpan & Cetak
            if (e.key === 'F10') {
                e.preventDefault();
                $('#btn-lanjut').click();
            }

            // ESC = Tutup Modal
            if (e.key === 'Escape') {
                $('#modalPelanggan').addClass('hidden');
            }

        });
        $('#bayar-input').on('keypress', function(e) {
            if (e.which == 13) { // 13 = Enter
                $('#btn-proses').click();
            }
        });
        $(document).ready(function() {

            const $search = $('#search-product');
            const $cards = $('.product-card');

            $search.on('keyup', function(e) {
                const keyword = $(this).val().toLowerCase().trim();
                let visibleCards = [];

                $cards.each(function() {
                    const nama = $(this).data('nama');
                    const barcode = String($(this).data('barcode'));

                    if (nama.includes(keyword) || barcode.includes(keyword)) {
                        $(this).show();
                        visibleCards.push(this);
                    } else {
                        $(this).hide();
                    }
                });


                if (e.key === 'Enter' && visibleCards.length === 1) {
                    $(visibleCards[0]).trigger('click');
                    $search.val('').focus();
                }
            });



        });
    </script>
    <script>
        $('#select-pelanggan').select2({
            placeholder: '-- Pilih Pelanggan --',
            allowClear: true,
            width: '100%',
            dropdownParent: $('#modal')
        });
        $(document).ready(function() {
            $('#select-pelanggan').select2({
                placeholder: '-- Pilih Pelanggan --',
                allowClear: true,
                width: '100%'
            });
        });
        let transaksi = {
            jenis: 'tunai',
            bayar: 'cash'
        };
        let cart = [];
        let total = 0;


        $('.product-card').click(function() {

            let stok = parseInt($(this).data('stok')) || 0;

            if (stok < 1) {
                alert('Stok barang ini sedang kosong!');
                return;
            }

            const beep = document.getElementById('beep-sound');
            beep.currentTime = 0;
            beep.play();

            let id = $(this).data('id');
            let nama = $(this).data('nama');
            let harga = parseFloat($(this).data('harga')) || 0;
            let diskon = parseFloat($(this).data('diskon')) || 0;

            // harga setelah diskon
            let hargaAkhir = harga;
            if (diskon > 0) {
                hargaAkhir = parseFloat((harga * (1 - diskon / 100)).toFixed(2));
            }

            let item = cart.find(i => i.id == id);

            if (item) {
                if (item.qty >= stok) {
                    alert('Jumlah melebihi stok!');
                    return;
                }
                item.qty++;
            } else {
                cart.push({
                    id,
                    nama,
                    harga: hargaAkhir,
                    diskon,
                    qty: 1
                });
            }

            renderCart();
        });


        /* ================= CART ================= */
        function renderCart() {
            let html = '';
            total = 0;

            cart.forEach((item, i) => {
                let subtotal = item.qty * item.harga;
                total += subtotal;

                html += `
        <div class="flex justify-between items-center mb-2">
            <div>
                <div>${item.nama}</div>
                <div class="text-xs text-gray-500">
                    ${item.qty} x Rp ${item.harga.toLocaleString()}
                    ${item.diskon && item.diskon > 0 ? `<span class="text-red-500">(-${item.diskon}%)</span>` : ''}
                </div>
            </div>
            <div class="flex gap-1">
                <button onclick="kurangiQty(${i})" class="px-2 bg-gray-200">-</button>
                <button onclick="tambahQty(${i})" class="px-2 bg-gray-200">+</button>
                <button onclick="hapusItem(${i})" class="px-2 bg-red-500 text-white">✕</button>
            </div>
        </div>`;
            });

            $('#cart-list').html(html || '<p class="text-gray-400">Keranjang kosong</p>');
            $('#total-harga').text('Rp ' + total.toLocaleString());
            toggleBayarInput();
        }

        function tambahQty(i) {
            cart[i].qty++;
            renderCart();
        }

        function kurangiQty(i) {
            cart[i].qty--;
            if (cart[i].qty <= 0) cart.splice(i, 1);
            renderCart();
        }

        function hapusItem(i) {
            if (confirm('Hapus item?')) {
                cart.splice(i, 1);
                renderCart();
            }
        }

        /* ================= BAYAR ================= */
        function toggleBayarInput() {
            if (transaksi.jenis === 'tunai' && transaksi.bayar === 'cash') {
                $('#bayar-wrapper').removeClass('hidden');
            } else {
                $('#bayar-wrapper').addClass('hidden');
                $('#bayar-input').val('');
                $('#bayar-error').addClass('hidden');
            }
        }

        $('#jenis_transaksi').change(function() {
            transaksi.jenis = this.value;
            toggleBayarInput();
        });
        $('#cara_bayar').change(function() {
            transaksi.bayar = this.value;
            toggleBayarInput();
        });

        $('#bayar-input').on('input', function() {
            let bayar = parseFloat(this.value) || 0;
            if (bayar < total) {
                $('#bayar-error').text('Uang bayar kurang').removeClass('hidden');
            } else {
                $('#bayar-error').addClass('hidden');
            }
        });

        /* ================= PROSES ================= */
        $('#btn-proses').click(function() {
            if (!cart.length) return alert('Keranjang kosong');

            let bayar = 0,
                kembalian = 0;

            if (transaksi.jenis === 'tunai' && transaksi.bayar === 'cash') {
                bayar = parseFloat($('#bayar-input').val());
                if (!bayar || bayar < total) return alert('Uang bayar tidak valid');
                kembalian = bayar - total;
            }

            $('#modal-total').text('Rp ' + total.toLocaleString());
            $('#modal-bayar').text(
                transaksi.bayar === 'cash' ? 'Rp ' + bayar.toLocaleString() : transaksi.bayar.toUpperCase()
            );
            $('#modal-kembalian').text(
                transaksi.bayar === 'cash' ? 'Rp ' + kembalian.toLocaleString() : total);

            let preview = '';
            cart.forEach(i => {
                preview += `<div class="flex justify-between">
            <span>${i.qty}x ${i.nama}${i.diskon && i.diskon>0 ? ' (-'+i.diskon+'%)' : ''}</span>
            <span>Rp ${(i.qty*i.harga).toLocaleString()}</span>
        </div>`;
            });
            $('#modal-cart-preview').html(preview);

            $('#modalPelanggan').removeClass('hidden').addClass('flex');
        });

        /* ================= SIMPAN ================= */
        $('#btn-lanjut').click(function() {

            let idPelanggan = $('#select-pelanggan').val();

            // if (!idPelanggan) {
            //     alert('Silakan pilih pelanggan');
            //     return;
            // }

            let bayar = null;
            let kembalian = 0;

            if (transaksi.jenis === 'tunai' && transaksi.bayar === 'cash') {
                bayar = parseFloat($('#bayar-input').val());
                if (!bayar || bayar < total) {
                    alert('Uang bayar tidak valid');
                    return;
                }
                kembalian = bayar - total;
            }

            $.ajax({
                url: "{{ route('kasir.store') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    id_pelanggan: $('#select-pelanggan').val(),
                    items: cart,
                    total: total,
                    bayar: transaksi.bayar === 'cash' ?
                        parseFloat($('#bayar-input').val()) : total, // 🔴 FIX
                    kembalian: transaksi.bayar === 'cash' ?
                        parseFloat($('#bayar-input').val()) - total : 0,
                    jenis_transaksi: transaksi.jenis,
                    cara_bayar: transaksi.bayar
                },
                success: function(res) {
                    if (res.status) {
                        window.open("{{ url('kasir/invoice') }}/" + res.id_penjualan, '_blank');
                        location.reload();
                    } else {
                        alert(res.message);
                    }
                },
                error: function(xhr) {
                    console.log(xhr.responseJSON); // 🔥 LIHAT ERROR SEBENARNYA
                    alert(JSON.stringify(xhr.responseJSON.errors));
                }
            });
        });

        /* ================= KEYBOARD ================= */
        $(document).keydown(e => {
            // if (e.key === "Enter" && $('#modalPelanggan').hasClass('hidden')) {
            //     e.preventDefault();
            //     $('#btn-proses').click();
            // }
            if (e.key === "Escape") {
                $('#modalPelanggan').addClass('hidden').removeClass('flex');
            }
        });
        $('#btn-batal,#btn-close-modal').click(() => $('#modalPelanggan').addClass('hidden').removeClass('flex'));
    </script>
@endsection
