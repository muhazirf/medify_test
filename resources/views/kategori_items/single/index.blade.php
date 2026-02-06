@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('kategori-items')}}" class="btn btn-secondary">← Kembali</a>
            </div>

            <div class="card">
                <div class="card-header">Detail Kategori</div>

                <div class="card-body">
                    @if($kategori)
                        <div class="mb-3">
                            <h4>Kode: {{ $kategori->kode }}</h4>
                            <h3>Nama: {{ $kategori->nama }}</h3>
                        </div>

                        <hr>

                        <h5>Items dalam Kategori ini:</h5>
                        @if($kategori->masterItems && $kategori->masterItems->count() > 0)
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Kode</th>
                                        <th>Nama Item</th>
                                        <th>Jenis</th>
                                        <th>Harga Beli</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($kategori->masterItems as $item)
                                        <tr>
                                            <td>{{ $item->kode }}</td>
                                            <td>{{ $item->nama }}</td>
                                            <td>{{ $item->jenis }}</td>
                                            <td>Rp {{ number_format($item->harga_beli) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <p class="text-muted">Tidak ada item dalam kategori ini.</p>
                        @endif
                    @else
                        <p class="text-danger">Kategori tidak ditemukan.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
