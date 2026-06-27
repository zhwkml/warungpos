<h1>Tambah Produk</h1>

<form action="/products" method="POST">
    @csrf

    <input type="text"
           name="name"
           placeholder="Nama Produk">

    <br><br>

    <select name="category_id">
        @foreach($categories as $category)
            <option value="{{ $category->id }}">
                {{ $category->name }}
            </option>
        @endforeach
    </select>

    <br><br>

    <input type="number"
           name="price"
           placeholder="Harga">

    <br><br>

    <input type="number"
           name="stock"
           placeholder="Stok">

    <br><br>

    <button type="submit">
        Simpan
    </button>
</form>