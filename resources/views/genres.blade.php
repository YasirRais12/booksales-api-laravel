<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>welcome</title>
</head>
<body>
    <h1>Ini adalah halaman genres</h1>
    <p>Selamat datang di halaman genres</p>

    @foreach ($genres as $item)
    <ul>
        <li>{{$item['name']}}</li>
        <li>{{$item['description']}}</li>
    </ul>
    @endforeach
</body>
</html>