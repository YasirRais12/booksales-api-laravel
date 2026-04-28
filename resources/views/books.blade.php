<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>welcome</title>
</head>
<body>
    <h1>Ini adalah halaman buku</h1>
    <p>Selamat datang di halaman buku</p>

    @foreach ($books as $item)
    <ul>
        <li>{{$item['title']}}</li>
        <li>{{$item['description']}}</li>
        <li>{{$item['price']}}</li>
        <li>{{$item['stock']}}</li>
    </ul>
    @endforeach
</html>