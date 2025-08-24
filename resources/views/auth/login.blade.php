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
        .auth-link-rg,
        .text-right a,
        .socials-login li a {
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
        
        /* Styling input field agar lebih modern */
        .group-input input {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 12px;
            transition: border-color 0.3s ease;
        }

        .group-input input:focus {
            outline: none;
            border-color: #4CAF50; /* Border hijau saat input fokus */
            box-shadow: 0 0 5px rgba(76, 175, 80, 0.5);
        }

        /* Tampilan divider yang lebih elegan */
        .auth-line {
            color: #555;
            font-weight: 500;
            margin-bottom: 15px;
            position: relative;
            text-align: center;
        }
        
        .auth-line::before, .auth-line::after {
            content: '';
            position: absolute;
            top: 50%;
            width: 40%;
            height: 1px;
            background-color: #ccc;
        }
        
        .auth-line::before { left: 0; }
        .auth-line::after { right: 0; }

        .row {
            display: flex;
            align-items: stretch;
            justify-content: space-around;
        }

        .separator {
            width: 1px;
            background-color: #ccc;
            margin: 0 20px;
        }

    </style>
    <form class="tf-form" action="{{ url('/login-proses') }}" method="POST">
        @csrf
        <h1>{{ $title }}</h1>
        <p class="mb-4 text-muted">Silakan masukkan username dan password Anda untuk login.</p>
        <div class="group-input">
            <label>Username</label>
            <input type="text" placeholder="Username" class="@error('username') is-invalid @enderror" value="{{ old('username') }}" name="username">
            @error('username')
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
        
        <button type="submit" class="tf-btn accent large mt-4">Log In</button>
        <div class="mt-3 text-right"> <a href="{{ url('/forgot-password') }}">Lupa Password? <i class="fa fa-key"></i></a></div>
    </form>
    <p class="mb-5 fw-3 text-center ">Belum punya akun? <a href="{{ url('/register') }}" class="auth-link-rg" >Daftar Sekarang</a></p>
    
    <div class="row">
        <div class="col">
            <div class="auth-line">Masuk Cepat</div>
            <ul class="bottom socials-login mb-4">
                <li><a href="{{ url('/presensi') }}">Absen Masuk <i class="fa fa-fingerprint"></i></a></li>
                <li><a href="{{ url('/presensi-pulang') }}">Absen Pulang <i class="fa fa-fingerprint"></i></a></li>
            </ul>
        </div>
        <div class="separator"></div>
        <div class="col">
            <div class="auth-line">QR Code</div>
            <ul class="bottom socials-login mb-4">
                <li><a href="{{ url('/qr-masuk') }}">Absen Masuk <i class="fa fa-qrcode"></i></a></li>
                <li><a href="{{ url('/qr-pulang') }}">Absen Pulang <i class="fa fa-qrcode"></i></a></li>
            </ul>
        </div>
    </div>
@endsection