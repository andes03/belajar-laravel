<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Home</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="text-center">
        <h1 class="mb-4">Selamat Datang di Aplikasi Laravel</h1>
        <p class="mb-4">Klik tombol di bawah untuk mulai</p>
        <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">Mulai</a>
    </div>
</body>
</html>
