<!-- resources/views/posts/show.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>Detail Post</title>
</head>
<body>
    <h1>{{ $post['judul'] }}</h1>
    <p>{{ $post['konten'] }}</p>

    <a href="{{ url('/') }}">Kembali ke Beranda</a>
</body>
</html>
