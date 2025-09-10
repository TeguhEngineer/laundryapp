@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12 border border-3 p-3">
                <h1>Input Transaksi</h1>

                <form action="{{ route('transaksi.store') }}" method="POST">
                    @csrf
                    {{-- Input Data Pelanggan --}}
                    <div class="form-group">
                        <label for="nama_pelanggan">Nama Pelanggan</label>
                        <input type="text" name="nama_pelanggan" id="nama_pelanggan" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label for="no_hp">Nomor HP</label>
                        <input type="text" name="no_hp" id="no_hp" class="form-control" required>
                    </div>

                    {{-- Input Data User --}}
                    <input type="hidden" name="users_id" value="{{ auth()->user()->id }}">



                    {{-- Dynamic Row for Detail Transaksi --}}
                    <h4>Detail Transaksi</h4>
                    <table class="table table-bordered" id="dynamic-detail-table">
                        <thead>
                            <tr>
                                <th>Paket</th>
                                <th>Layanan</th>
                                <th style="width: 87px;">Bobot Cuci</th>
                                <th style="width: 10px;">Satuan</th>
                                <th>Subtotal Paket</th>
                                <th>Subtotal Harga</th>
                                <th><button type="button" class="btn btn-success" id="add-detail-row">Tambah
                                        Detail</button></th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Row Template --}}
                            <tr>
                                <td>
                                    <select name="paket[0][paket_id]" class="form-control paket-select" required>
                                        <option >-- Pilih Paket --</option>
                                        @foreach ($dataPaket as $dp)
                                            <option value="{{ $dp->id }}" data-harga="{{ $dp->harga }}"
                                                data-satuan="{{ $dp->satuan }}">
                                                {{ $dp->nama_paket }}/{{ $dp->satuan }} |
                                                Rp {{ number_format($dp->harga, 0, ',', '.') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <select name="paket[0][layanan_id]" class="form-control layanan-select" required>
                                        <option >--Pilih Layanan --</option>
                                        @foreach ($dataLayanan as $dl)
                                            <option value="{{ $dl->id }}" data-harga="{{ $dl->harga }}">
                                                {{ $dl->nama_layanan }} | Rp {{ number_format($dl->harga, 0, ',', '.') }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>
                                <td>
                                    <input type="number" name="paket[0][bobot_cuci]" class="form-control bobot-input"
                                        value="1" min="1" required>
                                </td>
                                <td><input type="text" class="form-control" id="satuan-input" value=""></td>
                                <td>
                                    <input type="text" name="paket[0][harga]" class="form-control harga-input" readonly>
                                </td>
                                <td>
                                    <input type="text" class="form-control subtotal-input" readonly>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-danger remove-detail-row">Hapus</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    {{-- Input Total Harga --}}
                    <div class="form-group">
                        <label for="total_harga">Total Harga</label>
                        <input type="text" name="total_harga" id="total_harga" class="form-control" readonly>
                    </div>

                    <button type="submit" class="btn btn-primary mt-3">Bayar</button>
                </form>
            </div>

            {{-- Tabel Transaksi --}}
            <div class="col-12 mt-3">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr class="table-dark">
                            <th scope="col" class="text-center">#</th>
                            <th scope="col">No. Transaksi</th>
                            <th scope="col">Nama Pelanggan</th>
                            <th scope="col">Total Harga</th>
                            <th class="text-center">Detail</th>
                        </tr>
                    </thead>
                    @forelse ($dataTransaksi as $item)
                        <tbody>
                            <tr>
                                <th style="width: 50px;" class="text-center">{{ $loop->iteration }}</th>
                                <td>{{ $item->no_trx }}</td>
                                <td>{{ $item->pelanggan->nama_pelanggan }}</td>
                                <td>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <button class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#detail{{ $item->id }}">Detail</button>
                                </td>
                            </tr>
                        </tbody>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Data tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </table>
            </div>

            <!-- Modal Transaksi-->
            @foreach ($dataTransaksi as $detail)
                <div class="modal fade" id="detail{{ $detail->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
                    aria-hidden="true">
                    <div class="modal-dialog modal-sm">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">Detail Transaksi</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                    aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-6">
                                        NO. Transaksi
                                    </div>
                                    <div class="col-6 text-end text-danger">
                                        {{ $detail->no_trx }}
                                    </div>
                                    <hr>
                                    <div class="col-12 text-center">
                                        <h4>{{ $detail->pelanggan->nama_pelanggan }}</h4>
                                    </div>
                                    <hr>
                                    <div class="col-6">
                                        Tanggal Masuk
                                    </div>
                                    <div class="col-6 text-end">
                                        {{ $detail->created_at }}
                                    </div>
                                    <div class="col-6">
                                        Tanggal Keluar
                                    </div>
                                    <div class="col-6 text-end">
                                        -
                                    </div>

                                    <hr>
                                    <div class="col-6">
                                        Kasir
                                    </div>
                                    <div class="col-6 text-end">
                                        {{ $detail->user->username }}
                                    </div>
                                    <hr>
                                    @foreach ($detail->detail_transaksi as $dt)
                                        <div class="col-12 fw-semibold">
                                            {{ $dt->paket->nama_paket }} ({{ $dt->layanan->nama_layanan }}) | {{ $dt->bobot_cuci }}({{ $dt->paket->satuan }}) | Rp {{ number_format($dt->harga, 0, ',', '.') }}
                                        </div>
                                    @endforeach
                                    <hr>
                                    <div class="col-6 fw-bold">
                                        Total
                                    </div>
                                    <div class="col-6 text-end fw-bold">
                                        Rp {{ number_format($detail->total_harga, 0, ',', '.') }}
                                    </div>
                                    <hr>
                                    <div class="col-12 text-center">
                                        #Terimakasih
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer text-center">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection

@section('js')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            var rowIdx = 1;

            // Fungsi untuk format Rupiah
            function formatRupiah(angka) {
                var number_string = angka.toString().replace(/[^,\d]/g, ''),
                    split = number_string.split(','),
                    sisa = split[0].length % 3,
                    rupiah = split[0].substr(0, sisa),
                    ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                if (ribuan) {
                    separator = sisa ? '.' : '';
                    rupiah += separator + ribuan.join('.');
                }

                return 'Rp ' + rupiah + (split[1] ? ',' + split[1] : '');
            }

            // Fungsi untuk menghitung total harga
            function hitungTotalHarga() {
                var totalHarga = 0;

                // Loop setiap baris detail transaksi
                $('#dynamic-detail-table tbody tr').each(function() {
                    var hargaPaket = parseFloat($(this).find('.paket-select option:selected').data(
                        'harga')) || 0;
                    var hargaLayanan = parseFloat($(this).find('.layanan-select option:selected').data(
                        'harga')) || 0;
                    var bobotCuci = parseFloat($(this).find('.bobot-input').val()) || 0;

                    // Hitung subtotal: harga paket * bobot cuci + harga layanan
                    var subtotal = (hargaPaket * bobotCuci) + hargaLayanan;

                    // Update harga per paket dan subtotal
                    $(this).find('.harga-input').val(formatRupiah(hargaPaket * bobotCuci));
                    $(this).find('.subtotal-input').val(formatRupiah(subtotal));

                    // Tambahkan subtotal ke total harga
                    totalHarga += subtotal;
                });

                // Update total harga keseluruhan
                $('#total_harga').val(formatRupiah(totalHarga));
            }

            // Ketika ada perubahan pada input paket, layanan, atau bobot cuci, hitung ulang total harga
            $(document).on('change', '.paket-select, .layanan-select, .bobot-input', function() {
                hitungTotalHarga();
            });

            $('.paket-select').on('change', function() {
                // Get the selected option
                var selectedOption = $(this).find('option:selected');

                // Get the data-satuan value from the selected option
                var satuan = selectedOption.data('satuan');

                // Set the value of the input field
                $('#satuan-input').val(satuan);
            });

            // Fungsi untuk menambah baris baru detail transaksi
            $('#add-detail-row').click(function() {
                var newRow = `<tr>
            <td>
                <select name="paket[${rowIdx}][paket_id]" class="form-control paket-select" required>
                     <option >-- Pilih Paket --</option>
                    @foreach ($dataPaket as $dp)
                        <option value="{{ $dp->id }}" data-harga="{{ $dp->harga }} data-satuan="{{ $dp->satuan }}"">
                            {{ $dp->nama_paket }}/{{ $dp->satuan }} |
                            Rp {{ number_format($dp->harga, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <select name="paket[${rowIdx}][layanan_id]" class="form-control layanan-select" required>
                     <option >--Pilih Layanan --</option>
                    @foreach ($dataLayanan as $dl)
                        <option value="{{ $dl->id }}" data-harga="{{ $dl->harga }}">
                            {{ $dl->nama_layanan }} | Rp {{ number_format($dl->harga, 0, ',', '.') }}
                        </option>
                    @endforeach
                </select>
            </td>
           <td>
                <input type="number" name="paket[${rowIdx}][bobot_cuci]" class="form-control bobot-input"
                    value="1" min="1" required>
            </td>
            <td><input type="text" class="form-control" id="satuan-input" value=""></td>
            <td>
                <input type="text" name="paket[${rowIdx}][harga]" class="form-control harga-input" readonly>
            </td>
            <td>
                <input type="text" class="form-control subtotal-input" readonly>
            </td>
            <td>
                <button type="button" class="btn btn-danger remove-detail-row">Hapus</button>
            </td>
        </tr>`;

                // Tambah baris baru ke tabel
                $('#dynamic-detail-table tbody').append(newRow);
                rowIdx++;

                // Hitung ulang total harga setelah baris baru ditambahkan
                hitungTotalHarga();
            });

            // Fungsi untuk menghapus baris detail transaksi
            $(document).on('click', '.remove-detail-row', function() {
                $(this).closest('tr').remove();
                hitungTotalHarga(); // Hitung ulang total harga setelah baris dihapus
            });
        });
    </script>
@endsection
