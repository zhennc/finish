@extends('main')

@section('content')
    <style>
        :root {
            --navy-dark: #0f172a;
            --navy-light: #1e293b;
            --navy-accent: #334155;
            --bg-body: #f1f5f9;
            --white: #ffffff;
            --border-color: #e2e8f0;
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--navy-dark);
            padding: 20px;
        }

        .table-container {
            background: var(--white);
            border-radius: 16px;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            padding: 30px;
            margin: 50px auto;
            max-width: 1060px;
            border: 1px solid var(--border-color);
        }

        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 15px;
            flex-wrap: wrap;
        }

        h1 {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--navy-dark);
            margin: 0;
            border-left: 5px solid var(--navy-dark);
            padding-left: 15px;
        }

        .action-top {
            display: flex;
            gap: 10px;
        }

        .search-form {
            display: flex;
            gap: 8px;
        }

        input[type="text"] {
            border: 2px solid #f1f5f9;
            border-radius: 10px;
            padding: 10px 15px;
            font-size: 14px;
            background-color: #f8fafc;
            outline: none;
            transition: all 0.3s;
            width: 250px;
        }

        input[type="text"]:focus {
            border-color: var(--navy-dark);
            background-color: #fff;
            box-shadow: 0 0 0 4px rgba(15, 23, 42, 0.05);
        }

        .btn {
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-add {
            background-color: var(--navy-dark);
            color: white;
        }

        .btn-add:hover {
            background-color: #000;
            transform: translateY(-1px);
        }

        .btn-logout {
            background-color: #ef4444;
            color: white;
        }

        .btn-logout:hover {
            background-color: #dc2626;
        }

        .btn-reset {
            background-color: #cbd5e1;
            color: var(--navy-dark);
        }

        .btn-reset:hover {
            background-color: #94a3b8;
        }

        .btn-edit {
            background-color: #f1f5f9;
            color: var(--navy-dark);
        }

        .btn-edit:hover {
            background-color: #e2e8f0;
        }

        .btn-delete {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .btn-delete:hover {
            background-color: #fecaca;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            border-spacing: 0;
            border-radius: 12px;
            overflow: hidden;
            border-collapse: separate;
            box-shadow: 0 0 5px rgba(0, 0, 0, 0.164);
        }

        th {
            background-color: rgb(39, 39, 39);
            color: var(--white);
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 0.5px;
            font-weight: 700;
            padding: 15px;
            text-align: left;
            border-bottom: 2px solid var(--border-color);
        }

        td {
            padding: 15px;
            font-size: 14px;
            color: #475569;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
        }

        tr:hover {
            background-color: #fcfcfd;
        }

        .img-thumb {
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--border-color);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .pagination {
            margin-top: 25px;
            display: flex;
            justify-content: center;
        }
    </style>

    <div class="table-container">
        <div class="header-section">
            <h1>Data Kepala Daerah</h1>
            <div class="action-top">
                <a href="/kades/create" class="btn btn-add">+ Tambah Data</a>
                <a href="/logout" class="btn btn-logout">Logout</a>
            </div>
        </div>

        <div class="header-section">
            <form method="get" class="search-form">
                <input type="text" name="search" placeholder="Cari nama atau daerah..." value="{{ request('search') }}">
                <button type="submit" class="btn btn-add">Cari</button>
                <a href="/kades" class="btn btn-reset">Reset</a>
            </form>
        </div>

        <table>
            <thead>
                <tr>
                    <th style="text-align: center; width: 50px;">No.</th>
                    <th>Nama Lengkap</th>
                    <th>Jabatan</th>
                    <th>Wilayah</th>
                    <th>Admin</th>
                    <th>Foto</th>
                    <th style="text-align: center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kades as $item)
                    <tr>
                        <td style="text-align: center; font-weight: 600;">{{ $loop->iteration }}.</td>
                        <td style="font-weight: 600; color: var(--navy-dark)">{{ $item->name }}</td>
                        <td>{{ $item->jabatan->name }}</td>
                        <td>{{ $item->wilayah->name }}</td>
                        <td><span
                                style="font-size: 12px; background: #e0e7ff; color: #4338ca; padding: 4px 8px; border-radius: 6px;">{{ $item->user->name }}</span>
                        </td>
                        <td>
                            <img src="/image/{{ $item->image }}" alt="Foto" class="img-thumb" height="50"
                                width="50">
                        </td>
                        <td>
                            <div style="display: flex; justify-content: center; gap: 8px;">
                                <a href="/kades/{{ $item->id }}/edit" class="btn btn-edit">Edit</a>
                                <form action="/kades/{{ $item->id }}" method="POST" style="margin:0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-delete"
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; padding: 50px; color: #94a3b8;">
                            <i>Data tidak ditemukan atau masih kosong.</i>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="pagination">
            {{ $kades->links() }}
        </div>
    </div>
@endsection
