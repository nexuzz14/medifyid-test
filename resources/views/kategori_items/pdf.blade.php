<!DOCTYPE html>
<html>
<head>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; }
        footer { position:absolute; bottom:10px; font-size:11px; }
    </style>
</head>
<body>

<h3>Detail Kategori</h3>

<p><strong>Nama:</strong> {{ $kategori->nama }}</p>
<p><strong>Kode:</strong> {{ $kategori->kode }}</p>

<h4>Daftar Items</h4>

<table>
    <thead>
        <tr>
            <th>Nama Item</th>
            <th>Supplier</th>
            <th>Harga</th>
        </tr>
    </thead>
    <tbody>
        @foreach($kategori->items as $i)
        <tr>
            <td>{{ $i->nama }}</td>
            <td>{{ $i->supplier }}</td>
            <td>{{ $i->harga_beli }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<footer>
    Dicetak pada: {{ now() }}
</footer>

</body>
</html>
