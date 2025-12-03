@extends('layouts.app')

@section('content')
<div class="container">
    <a href="{{ url('kategori-items') }}" class="btn btn-secondary mb-2">Kembali</a>

    <div class="card">
        <div class="card-header">Detail Kategori</div>

        <div class="card-body">

            <table class="table table-bordered">
                <tr><th>Nama</th><td>{{ $kategori->nama }}</td></tr>
                <tr><th>Kode</th><td>{{ $kategori->kode }}</td></tr>
            </table>

            <a href="{{ url('kategori-items/pdf/'.$kategori->id) }}" class="btn btn-danger mb-3">
                Download PDF
            </a>

            <h5>List Items</h5>

            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nama Item</th>
                        <th>Jenis</th>
                        <th>Supplier</th>
                        <th>Harga</th>
                        <th>Laba</th>
                    </tr>
                </thead>

                <tbody>
                @foreach($kategori->items as $item)
                    <tr>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->jenis }}</td>
                        <td>{{ $item->supplier }}</td>
                        <td>{{ $item->harga_beli }}</td>
                        <td>{{ $item->laba }}%</td>
                    </tr>
                @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>
@endsection
