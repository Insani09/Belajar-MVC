<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Category</title>
</head>
<body>
    <table>
        <tr>
            <th>Id</th>
            <th>name</th>
        </tr>
        @foreach ($categories as $category)
         <tr>
            <td>{{ $category->id }}</td>
            <td>{{ $category->name }}</td>
        </tr>
        @endforeach
       
    </table>
</body>
<style>
    body {
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background-color: #fffffff4; /* Warna latar belakang halaman yang lembut */
        color: #333;
        margin: 20px;
        display: flex;
        flex-direction: column; /* Mengatur item secara vertikal */
        justify-content: flex-start; /* Pusatkan konten utama */
        align-items: center;
        min-height: 100vh;
        padding-top: 50px; /* Sedikit ruang dari atas */
    }

    /* Styling untuk tabel */
    table {
        width: 90%; /* Lebar yang cukup besar */
        max-width: 900px;
        border-collapse: collapse;
        margin-top: 20px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1); /* Bayangan yang lebih menonjol */
        background-color: #ffffff; /* Latar belakang tabel putih */
        border-radius: 12px; /* Sudut lebih membulat */
        overflow: hidden;
    }

    /* Styling untuk Header Tabel (Id dan Name) */
    th {
        background-color: #1d4ed8; /* Biru tua yang elegan */
        color: white;
        padding: 15px 20px;
        text-align: left;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    /* Styling untuk Sel Data */
    td {
        padding: 12px 20px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb; /* Garis pemisah yang sangat halus */
        transition: background-color 0.3s ease; /* Transisi untuk efek hover yang halus */
    }

    /* Selang-seling warna baris (Zebra Striping) */
    tr:nth-child(even) {
        background-color: #f8fafc; /* Biru sangat muda/abu-abu */
    }

    /* Efek hover pada baris */
    tr:hover {
        background-color: #bfdbfe; /* Warna biru muda saat di-hover */
        cursor: pointer;
    }

    /* Styling khusus untuk kolom ID */
    td:first-child {
        font-weight: 600;
        color: #3b82f6; /* Biru cerah untuk ID */
    }
</style>
</html>