@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12">
                <table class="table table-striped table-bordered table-hover">
                    <thead>
                        <tr class="table-dark">
                            <th scope="col" class="text-center">#</th>
                            <th scope="col">Nama</th>
                            <th scope="col">Nomor HP</th>
                        </tr>
                    </thead>
                    @forelse ($dataPelanggan as $item)
                        
                    <tbody>
                        <tr>
                            <th style="width: 50px;" class="text-center">{{ $loop->iteration }}</th>
                            <td>{{ $item->nama_pelanggan }}</td>
                            <td>{{ $item->no_hp }}</td>
                        </tr>
                    </tbody>
                    @empty
                        <tr>
                            <td class="text-center" colspan="3">Data tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </table>
            </div>
        </div>
    </div>
@endsection
