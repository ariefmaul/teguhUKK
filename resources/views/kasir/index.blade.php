@extends('layouts.kasir')

@section('content')
    <div class="flex justify-between items-center p-6">
        <h1 class="text-2xl font-bold">Kasir</h1>
    </div>

    <div class="grid grid-cols-12 gap-6 p-6">

        {{-- PRODUK --}}
        <div class="col-span-8 bg-white p-6 rounded-2xl shadow">
            <input type="text" id="search-product" placeholder="Cari nama barang / scan barcode..."
                class="w-full mb-6 px-4 py-3 border rounded-xl focus:ring focus:ring-slate-200" />

            <div class="grid grid-cols-4 gap-4" id="product-list">
                @foreach ($barangs as $barang)
                    @php
                        $diskon = floatval($barang->diskon);
                        $hargaAkhir = $barang->harga_jual;
                        if ($diskon > 0) {
                            $hargaAkhir = round($hargaAkhir * (1 - $diskon / 100));
                        }
                    @endphp
                    <div class="p-4 border rounded-xl hover:shadow cursor-pointer product-card "
                        data-id="{{ $barang->id_barang }}" data-nama="{{ strtolower($barang->nama_barang) }}"
                        data-barcode="{{ $barang->barcode }}" data-harga="{{ $barang->harga_jual }}"
                        data-diskon="{{ $diskon }}" data-stok="{{ $barang->stok }}">

                        <h4 class="font-semibold">
                            {{ $barang->nama_barang }}</h4>
                        <p class="text-sm text-gray-500">
                            @if ($diskon > 0)
                                <span class="line-through text-gray-400">Rp {{ number_format($barang->harga_jual) }}</span>
                                <br>
                            @endif
                            Rp {{ number_format($hargaAkhir) }}
                            @if ($diskon > 0)
                                <span class="text-xs text-red-500">(-{{ $diskon }}%)</span>
                            @endif
                        </p>
                        <p class="text-xs text-gray-400">
                            Stok: {{ $barang->stok }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- KERANJANG --}}
        <div class="col-span-4 bg-white rounded-xl shadow p-4 flex flex-col">

            <h2 class="text-lg font-bold mb-2">🛒 Keranjang</h2>

            <div id="cart-list" class="flex-1 overflow-y-auto text-sm mb-2"></div>

            <hr class="my-2">

            <label class="text-sm font-semibold">Jenis Transaksi</label>
            <select id="jenis_transaksi" class="border rounded p-2 mb-2">
                <option value="tunai">Tunai</option>
                <option value="kredit">Kredit</option>
            </select>

            <label class="text-sm font-semibold">Cara Bayar</label>
            <select id="cara_bayar" class="border rounded p-2 mb-2">
                <option value="cash">Cash</option>
                <option value="transfer">Transfer</option>
                <option value="qris">QRIS</option>
            </select>

            <div class="flex justify-between font-bold text-lg my-2">
                <span>Total</span>
                <span id="total-harga">Rp 0</span>
            </div>

            {{-- INPUT BAYAR (HANYA CASH + TUNAI) --}}
            <div id="bayar-wrapper" class="hidden mt-2">
                <label class="text-sm font-semibold">Uang Bayar (Cash)</label>
                <input type="number" id="bayar-input" class="border rounded p-2 w-full" placeholder="Masukkan uang">
                <p class="text-xs text-red-500 mt-1 hidden" id="bayar-error"></p>
            </div>

            <button id="btn-proses" class="bg-green-600 text-white py-2 rounded-xl hover:bg-green-700 mt-3">
                Bayar (F9)
            </button>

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
