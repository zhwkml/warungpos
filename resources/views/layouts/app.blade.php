<!DOCTYPE html>
<html>
<head>
    <title>WarungPOS Ampera Babe</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>

        body{
            background:#F8F4F0;
        }

        .navbar-custom{
            background:#800020;
        }

        .btn-maroon{
            background:#800020;
            color:white;
        }

        .btn-maroon:hover{
            background:#5C0013;
            color:white;
        }

        .card-custom{
            border:none;
            border-radius:25px;
            box-shadow:0 8px 20px rgba(0,0,0,0.08);
            transition:0.3s;
        }

        .card-custom:hover{
            transform:translateY(-5px);
            box-shadow"0 15px 30px rgba(0,0,0,0,15);
        }

        .dashboard-card{
            border-radius:20px;
            color:white;
        }

        .sales{
            background:#800020;
        }

        .expense{
            background:#C0392B;
        }

        .profit{
            background:#D4AF37;
            color:black;
        }

    </style>

</head>

<body>

<nav class="navbar navbar-expand-lg navbar-custom shadow">

<div class="container">

<a class="navbar-brand text-white fw-bold"
href="/">
🍛 WarungPOS Ampera Babe
</a>

<div>

<a href="/" class="btn btn-light me-2">Dashboard</a>

<a href="/cashier" class="btn btn-light me-2">Kasir</a>

<a href="/products" class="btn btn-light me-2">Produk</a>

<a href="/categories" class="btn btn-light me-2">Kategori</a>

<a href="/expenses" class="btn btn-light">
Pengeluaran
</a>

<a href="/reports"
   class="btn btn-light">

    Laporan

</a>

<a href="/backup"
   class="btn btn-warning">

    Backup Data

</a>

<a href="/transactions"
   class="btn btn-light">

    Transaksi

</a>
</div>

</div>

</nav>

<div class="container mt-4">

@yield('content')

</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>


</body>
</html>