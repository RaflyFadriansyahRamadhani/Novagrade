@extends('layout.auth')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5">
            
            <div class="text-center mb-4">
                <h2 class="fw-bold text-success m-0">NOVAGRADE</h2>
                <p class="text-muted small">Registrasi Akun Sistem Baru</p>
            </div>

            <div class="card auth-card p-4">
                <h4 class="fw-bold text-dark mb-3 text-center">Buat Akun Baru</h4>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 small mb-3">
                        <ul class="mb-0 ps-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('register') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Nama dan gelar..." value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Alamat Email</label>
                        <input type="email" name="email" class="form-control" placeholder="guru@gmail.com" value="{{ old('email') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kata Sandi (Min 6 Karakter)</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Pilih Hak Akses (Role)</label>
                        <select name="role" class="form-select" required>
                            <option value="guru" {{ old('role') == 'guru' ? 'selected' : '' }}>👨‍🏫 Guru Pengampu</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>🏢 Administrator</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100 fw-bold mt-2">Register</button>
                </form>

                <div class="text-center mt-4 border-top pt-3">
                    <small class="text-muted">Sudah punya akun resmi? <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Login Disini</a></small>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection