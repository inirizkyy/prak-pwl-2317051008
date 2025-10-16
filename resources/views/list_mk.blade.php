
@extends('layouts.app')
@section('content')

    <style>
        body {
            background-color: #ffffff;
            font-family: 'Poppins', sans-serif;
        }
        .main-container {
            max-width: 900px;
            margin: 60px auto;
        }
        .card {
            background-color: #e9f7ef;
            border: none;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            border-radius: 16px;
            padding: 30px;
        }
        h1 {
            color: #155724;
            font-weight: 700;
        }
        a.add-btn {
            color: #28a745;
            font-weight: 600;
            text-decoration: none;
        }
        a.add-btn:hover {
            text-decoration: underline;
        }
        table {
            background-color: #fff;
            border-radius: 10px;
            overflow: hidden;
        }
        thead {
            background-color: #28a745;
            color: #fff;
        }
        th, td {
            vertical-align: middle;
        }
        .btn-edit {
            background-color: #218838;
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-edit:hover {
            background-color: #1e7e34;
        }
        .btn-delete {
            background-color: #dc3545;
            color: white;
            border: none;
            padding: 6px 14px;
            border-radius: 8px;
            transition: 0.3s;
        }
        .btn-delete:hover {
            background-color: #c82333;
        }
    </style>


    <div class="main-container">
        <div class="card">
            <h1>Daftar Mata Kuliah</h1>
            <a href="{{ route('matakuliah.create') }}" class="add-btn">+ Tambah Mata Kuliah Baru</a>

            <table class="table table-bordered mt-3">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Mata Kuliah</th>
                        <th>SKS</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mks as $mk)
                        <tr>
                            <td>{{ $mk->id }}</td>
                            <td>{{ $mk->nama_mk }}</td>
                            <td>{{ $mk->sks }}</td>
                            <td>
                                <a href="{{ route('matakuliah.edit', $mk->id) }}" class="btn-edit">Edit</a>
                                <form action="{{ route('matakuliah.destroy', $mk->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" onclick="return confirm('Yakin ingin menghapus mata kuliah ini?')">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

@endsection
