@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center g-4">
            <div class="col-4">
                <h4 class="text-center">Input Layanan</h4>
                <div class="border border-3 p-2">
                    <form action="/create-layanan" method="POST">
                        @csrf
                        <label for="">Nama Layanan</label>
                        <input type="text" name="nama_layanan" class="form-control">
                        <label for="Keterangan">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control">
                        <label for="">Harga</label>
                        <input type="text" name="harga" class="form-control">
                        <button class="btn btn-primary mt-2 form-control" type="submit">Simpan</button>
                    </form>
                </div>
            </div>
            <div class="col-8">
                <h4 class="text-center">Tabel Layanan</h4>
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr class="table-dark">
                            <th scope="col" class="text-center">#</th>
                            <th scope="col">Nama Layanan</th>
                            <th scope="col">Keterangan</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    @forelse ($dataLayanan as $layanan)
                        <tbody>
                            <tr>
                                <th style="width: 50px;" class="text-center">{{ $loop->iteration }}</th>
                                <td>{{ $layanan->nama_layanan }}</td>
                                <td>{{ $layanan->keterangan }}</td>
                                <td>Rp{{ number_format($layanan->harga, 0, ',', '.') }}</td>
                                <td>
                                    <form action="/delete-layanan/{{ $layanan->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        </tbody>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center">Belum ada data.</td>
                        </tr>
                    @endforelse
                </table>
            </div>

            <div class="col-4">
                <h4 class="text-center">Input Paket</h4>
                <div class="border border-3 p-2">
                    <form action="/create-paket" method="POST">
                        @csrf
                        <label for="">Nama Paket</label>
                        <input type="text" name="nama_paket" class="form-control">
                        <label for="">Satuan</label>
                        <select name="satuan" id="satuan" class="form-select">
                            <option value="kg">Kilogram</option>
                            <option value="pcs">PCS</option>
                        </select>
                        <label for="">Harga</label>
                        <input type="text" name="harga" class="form-control">
                        <button class="btn btn-primary mt-2 form-control" type="submit">Simpan</button>
                    </form>
                </div>
            </div>
            <div class="col-8">
                <h1 class="text-center mt-4">Tabel Paket</h1>
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr class="table-dark">
                            <th scope="col" class="text-center">#</th>
                            <th scope="col">Nama Paket</th>
                            <th scope="col">Satuan</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    @forelse ($dataPaket as $paket)
                        <tbody>
                            <tr>
                                <th style="width: 50px;" class="text-center">{{ $loop->iteration }}</th>
                                <td>{{ $paket->nama_paket }}</td>
                                <td>{{ $paket->satuan }}</td>
                                <td>Rp{{ number_format($paket->harga, 0, ',', '.') }} / {{ $paket->satuan }}</td>
                                <td>
                                    <form action="/delete-paket/{{ $paket->id }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" type="submit">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        </tbody>
                    @empty
                        <tr>
                            <td class="text-center" colspan="5">Data tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </table>
            </div>
        </div>
    </div>
@endsection
