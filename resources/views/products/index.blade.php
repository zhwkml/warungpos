<h1>Daftar Produk</h1>

<a href="/products/create">
    Tambah Produk
</a>

<table border="1">
    <tr>
        <th>Nama</th>
        <th>Kategori</th>
        <th>Harga</th>
        <th>Stok</th>
    </tr>

    @foreach($products as $product)
    <tr>
        <td>{{ $product->name }}</td>
        <td>{{ $product->category->name }}</td>
        <td>Rp {{ number_format($product->price) }}</td>
        <td>{{ $product->stock }}</td>
    </tr>
    @endforeach
</table>