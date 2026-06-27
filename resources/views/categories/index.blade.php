<h1>Daftar Kategori</h1>

<a href="/categories/create">
    Tambah Kategori
</a>

<ul>
    @foreach($categories as $category)
        <li>{{ $category->name }}</li>
    @endforeach
</ul>