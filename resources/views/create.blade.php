@extends('main')

@section('content')
    <style>
        :root {
            --navy-dark: #0f172a;
            --navy-primary: #1e293b;
            --navy-accent: #334155;
            --blue-highlight: #38bdf8;
            --bg-body: #f1f5f9;
            --white: #ffffff;
        }

        body {
            background-color: var(--bg-body);
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            color: var(--navy-dark);
        }

        .form-container {
            display: flex;
            flex-direction: column;
            gap: 0;
            width: 95%;
            max-width: 500px;
            background: var(--white);
            border-radius: 20px;
            margin: 50px auto;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            overflow: hidden;
            border: 1px solid rgba(226, 232, 240, 0.8);
        }

        .form-header {
            background-color: var(--navy-dark);
            padding: 30px;
            color: white;
            text-align: center;
        }

        .form-header h1 {
            margin: 0;
            font-size: 1.25rem;
            letter-spacing: 0.5px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .form-body {
            padding: 40px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .input-group label {
            font-size: 12px;
            font-weight: 700;
            color: var(--navy-accent);
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        input[type="text"],
        select, textarea {
            border: 2px solid #f1f5f9;
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            background-color: #f8fafc;
            color: var(--navy-dark);
            transition: all 0.3s ease;
        }

        input:focus,
        select:focus, textarea:focus {
            outline: none;
            border-color: var(--navy-dark);
            background-color: white;
            box-shadow: 0 0 0 4px rgba(15, 23, 42, 0.05);
        }

        input[type="file"] {
            font-size: 13px;
            color: var(--navy-accent);
            background: #f8fafc;
            padding: 10px;
            border-radius: 12px;
            border: 2px dashed #cbd5e1;
        }

        .helper-text {
            font-size: 11px;
            color: #64748b;
            font-style: italic;
            margin-top: -12px;
        }

        .form-footer {
            padding: 0 40px 40px 40px;
            display: flex;
            gap: 15px;
        }

        .btn {
            flex: 1;
            padding: 14px;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            text-align: center;
            border: none;
        }

        .btn-submit {
            background-color: var(--navy-dark);
            color: white;
        }

        .btn-submit:hover {
            background-color: #000;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(15, 23, 42, 0.3);
        }

        .btn-back {
            background-color: #fff;
            color: var(--navy-dark);
            border: 2px solid var(--navy-dark);
        }

        .btn-back:hover {
            background-color: #f1f5f9;
        }
    </style>

    <div class="form-container">
        <div class="form-header">
            <h1>{{ isset($kades) ? 'Update' : 'Registrasi' }} Kepala wilayah</h1>
        </div>

        <form action="{{ isset($kades) ? '/kades/' . $kades->id : '/kades' }}" method="POST" enctype="multipart/form-data">
            @csrf
            @isset($kades)
                @method('PUT')
            @endisset

            <div class="form-body">
                <div class="input-group">
                    <label>Nama Lengkap</label>
                    <input type="text" name="name" placeholder="Contoh: Budi Santoso" required
                        value="{{ old('name', $kades->name ?? '') }}">
                </div>

                <div class="input-group">
                    <label>Posisi Jabatan</label>
                    <select name="jabatan_id" required>
                        <option value="" selected disabled>Pilih Jabatan...</option>
                        @foreach ($jabatan as $item)
                            <option value="{{ $item->id }}"
                                {{ old('jabatan_id', $kades->jabatan_id ?? '') == $item->id ? 'selected' : '' }}>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="input-group">
                    <label>Wilayah Administrasi</label>
                    <select name="wilayah_id" required>
                        <option value="" selected disabled>Pilih wilayah...</option>
                        @foreach ($wilayah as $item)
                            <option value="{{ $item->id }}"
                                {{ old('wilayah_id', $kades->wilayah_id ?? '') == $item->id ? 'selected' : '' }}>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="input-group">
                    <label>User Pengelola</label>
                    <select name="user_id" required>
                        <option value="" selected disabled>Hubungkan ke User...</option>
                        @foreach ($user as $item)
                            <option value="{{ $item->id }}"
                                {{ old('user_id', $kades->user_id ?? '') == $item->id ? 'selected' : '' }}>
                                {{ $item->name }}
                            </option>
                        @endforeach
                    </select>
                </div>


                <div class="input-group">
                    <label>Detail</label>
                    <textarea type="text" name="uraian" placeholder="Detail Masa Jabatan..." required rows="4">{{ old('uraian', $kades->uraian ?? '') }}</textarea>
                </div>

                <div class="input-group">
                    <label>Foto Resmi</label>
                    <input type="file" name="image" {{ isset($kades) ? '' : 'required' }}>
                </div>
                @if (isset($kades))
                    <p class="helper-text">*Biarkan kosong jika tidak ada perubahan foto</p>
                @endif
            </div>

            <div class="form-footer">
                <a href="/kades" class="btn btn-back">Kembali</a>
                <button type="submit" class="btn btn-submit">Simpan</button>
            </div>
        </form>
    </div>
@endsection
