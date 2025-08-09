<!DOCTYPE html>
<html>
<head>
    <title>Daftar Siswa</title>
    <style>
        .container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            max-width: 800px;
            margin: auto;
        }
        .card {
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 16px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background-color: #ddd;
        }
        .card h3 {
            margin: 0;
        }
        .username {
            font-size: 14px;
            color: gray;
        }
        .desc {
            font-size: 14px;
            margin-top: 4px;
        }
    </style>
</head>
<body>

<h1 style="text-align: center;">Daftar Siswa</h1>

<div class="container">
    @foreach($students as $student)
        <div class="card">
            <div class="avatar"></div>
            <div>
                <h3>{{ $student['nama'] }}</h3>
                <div class="username">{{ $student['username'] }}</div>
                <div class="desc">{{ $student['deskripsi'] }}</div>
            </div>
        </div>
    @endforeach
</div>

</body>
</html>