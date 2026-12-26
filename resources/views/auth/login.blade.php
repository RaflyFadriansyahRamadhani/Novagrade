@extends('layout.auth')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            
            <div class="text-center mb-4">
                <h2 class="fw-bold text-primary m-0">NOVAGRADE</h2>
                <p class="text-muted small">Sistem Pengolahan Nilai SMAN 23 Jakarta</p>
            </div>

            <div class="card auth-card p-4">
                <h4 class="fw-bold text-dark mb-3 text-center">Masuk Dashboard</h4>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small mb-3">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger py-2 small text-center mb-3">
                        ⚠️ {{ session('error') }}
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success py-2 small text-center mb-3">
                        ✅ {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('login.submit') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Alamat Email</label>
                        <input type="email" name="email" class="form-control form-control-lg" placeholder="contoh@gmail.com" value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kata Sandi (Password)</label>
                        <input type="password" name="password" class="form-control form-control-lg" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold mt-2">Sign In</button>
                </form>

                <div class="text-center mt-4 border-top pt-3">
                    <small class="text-muted">Belum punya akun? <a href="{{ route('register.form') }}" class="text-decoration-none fw-bold">Daftar Sekarang</a></small>
                    <br>
                    <small class="text-muted">Siswa ingin cek nilai? <a href="{{ route('siswa.public.index') }}" class="text-decoration-none fw-bold text-success">Cari Siswa</a></small>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection