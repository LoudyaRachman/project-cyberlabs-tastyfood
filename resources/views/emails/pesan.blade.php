<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pesan Baru</title>
</head>
<body>
    <h2>Pesan Baru dari Form Kontak</h2>
    <p><strong>Subject:</strong> {{ $data['subject'] }}</p>
    <p><strong>Nama:</strong> {{ $data['nama'] }}</p>
    <p><strong>Email:</strong> {{ $data['email'] }}</p>
    <p><strong>Pesan:</strong></p>
    <p>{{ $data['pesan'] }}</p>

    <hr>
    <small>Email ini dikirim otomatis dari website Tasty Food.</small>
</body>
</html>
