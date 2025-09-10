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
                            <th scope="col">Role</th>
                        </tr>
                    </thead>
                    @forelse ($dataKasir as $item)
                        <tbody>
                            <tr>
                                <th style="width: 50px;" class="text-center">{{ $loop->iteration }}</th>
                                <td>{{ $item->username }}</td>
                                <td>{{ $item->role }}</td>
                            </tr>
                        </tbody>
                    @empty
                        <td colspan="3" class="text-center">Belum ada data.</td>
                    @endforelse
                </table>
            </div>
        </div>
    </div>
@endsection
