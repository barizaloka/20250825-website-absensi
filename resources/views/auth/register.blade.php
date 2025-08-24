@extends('templates.login')
@section('container')
    <style>
        /* Mengubah font dan menambahkan gradasi latar belakang untuk sentuhan modern */
        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background: linear-gradient(135deg, #f0f4f7, #e0e8ef); /* Gradasi abu-abu muda */
        }

        /* Styling tambahan untuk form container */
        .tf-form {
            background: #ffffff;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
            padding: 40px;
            max-width: 450px;
            margin: 50px auto;
        }

        /* Mengubah warna utama menjadi hijau yang lebih cerah dan modern */
        .tf-btn.accent,
        .auth-link-rg {
            color: #4CAF50; /* Hijau */
        }
        
        /* Mengubah latar belakang tombol menjadi hijau */
        .tf-btn.accent {
            background-color: #4CAF50;
            color: white;
            border: none;
            transition: all 0.3s ease; /* Efek transisi halus */
        }

        .tf-btn.accent:hover {
            background-color: #45a049;
            transform: translateY(-2px); /* Efek tombol naik sedikit saat di-hover */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        }
        
        /* Styling input field dan select agar lebih modern */
        .group-input input,
        .group-input select {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px;
            transition: border-color 0.3s ease;
            width: 100%;
            box-sizing: border-box;
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
        }

        .group-input input:focus,
        .group-input select:focus {
            outline: none;
            border-color: #4CAF50; /* Border hijau saat input fokus */
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
        }

    </style>
    <form class="tf-form" action="{{ url('/register-proses') }}" method="POST">
        @csrf
        <h1>{{ $title }}</h1>
        <p class="mb-4 text-muted">Silakan isi formulir di bawah ini untuk membuat akun baru Anda.</p>
        <div class="group-input">
            <label>Nama Lengkap</label>
            <input type="text" placeholder="Nama Lengkap" class="@error('name') is-invalid @enderror" value="{{ old('name') }}" name="name">
            @error('name')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
            @enderror
        </div>
        <div class="group-input">
            <label>Username</label>
            <input type="text" placeholder="Username" class="@error('username') is-invalid @enderror" value="{{ old('username') }}" name="username">
            @error('username')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
            @enderror
        </div>
        <div class="group-input mt-4">
            <label>Email</label>
            <input type="email" placeholder="contoh@mail.com" class="@error('email') is-invalid @enderror" value="{{ old('email') }}" name="email">
            @error('email')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
            @enderror
        </div>
        <div class="group-input auth-pass-input last">
            <label>Password</label>
            <input type="password" class="password-input @error('password') is-invalid @enderror" placeholder="Password" name="password">
            <a class="icon-eye password-addon" id="password-addon"></a>
            @error('password')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
            @enderror
        </div>
        <div class="group-input auth-pass-input last mt-4">
            <label>Ulangi Password</label>
            <input type="password" class="password-input @error('password_confirmation') is-invalid @enderror" placeholder="Ulangi Password" name="password_confirmation">
            <a class="icon-eye password-addon" id="password-addon"></a>
            @error('password_confirmation')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
            @enderror
        </div>

        <div class="group-input mt-4">
            <label>Jabatan</label>
            <select name="jabatan_id" id="jabatan_id">
              <option value="">-- Pilih Jabatan --</option>
              @foreach ($data_jabatan as $dj)
                @if(old('jabatan_id') == $dj->id)
                  <option value="{{ $dj->id }}" selected>{{ $dj->nama_jabatan }}</option>
                @else
                  <option value="{{ $dj->id }}">{{ $dj->nama_jabatan }}</option>
                @endif
              @endforeach
            </select>
            @error('jabatan_id')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
            @enderror
        </div>

        <div class="group-input mt-4">
            <label>Lokasi</label>
            <select name="lokasi_id" id="lokasi_id">
              <option value="">-- Pilih Lokasi --</option>
              @foreach ($data_lokasi as $dl)
                @if(old('lokasi_id') == $dl->id)
                  <option value="{{ $dl->id }}" selected>{{ $dl->nama_lokasi }}</option>
                @else
                  <option value="{{ $dl->id }}">{{ $dl->nama_lokasi }}</option>
                @endif
              @endforeach
            </select>
            @error('lokasi_id')
              <div class="invalid-feedback">
                  {{ $message }}
              </div>
            @enderror
        </div>
        

        <button type="submit" class="tf-btn accent large mt-4">Daftar</button>
    </form>
    <p class="mb-9 fw-3 text-center ">Sudah punya akun? <a href="{{ url('/') }}" class="auth-link-rg" >Login</a></p>
    
@endsection