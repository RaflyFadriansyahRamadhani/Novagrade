<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NovaGrade</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="d-flex">

    <div class="bg-dark text-white p-3" style="width: 250px; min-height: 100vh;">
        <h4 class="fw-bold text-primary mb-3">NovaGrade</h4>
        
        @if(Auth::check())
            <div class="small text-muted mb-2">
                Logged in as: <strong class="text-light">{{ ucfirst(Auth::user()->role) }}</strong>
            </div>
        @endif
        
        <hr>

        <a href="/dashboard" class="text-white d-block mb-2 text-decoration-none {{ Request::is('dashboard*') ? 'bg-primary fw-bold rounded p-2 shadow-sm' : '' }}">📊 Dashboard</a>
        
        <hr class="bg-secondary">

        @if(Auth::check())
            
            @if(Auth::user()->role === 'admin')
                <div class="small text-uppercase text-muted mt-3 mb-2">Data Master (Admin)</div>
                
                <a href="{{ route('guru.index') }}" 
                   class="text-white d-block mb-2 text-decoration-none {{ Request::is('guru') || Request::is('guru/*') ? 'bg-primary fw-bold rounded p-2 shadow-sm' : '' }}">
                    👨‍🏫 Data Guru
                </a>
                
                <a href="{{ route('siswa.index') }}" 
                   class="text-white d-block mb-2 text-decoration-none {{ Request::is('siswa') || Request::is('siswa/*') ? 'bg-primary fw-bold rounded p-2 shadow-sm' : '' }}">
                    👨‍🎓 Data Siswa
                </a>
                
                <a href="{{ route('kelas.index') }}" 
                   class="text-white d-block mb-2 text-decoration-none {{ Request::is('kelas') || Request::is('kelas/*') ? 'bg-primary fw-bold rounded p-2 shadow-sm' : '' }}">
                    🏫 Data Kelas
                </a>
                
                <a href="{{ route('mapel.index') }}" 
                   class="text-white d-block mb-2 text-decoration-none {{ Request::is('mapel') || Request::is('mapel/*') ? 'bg-primary fw-bold rounded p-2 shadow-sm' : '' }}">
                    📚 Mata Pelajaran
                </a>

                <div class="small text-uppercase text-muted mt-3 mb-2">Ploting Kurikulum</div>

                <a href="{{ route('kelas-mapel.index') }}" 
                   class="text-white d-block mb-2 text-decoration-none {{ Request::is('kelas-mapel*') ? 'bg-primary fw-bold rounded p-2 shadow-sm' : '' }}">
                    🔗 Ploting Kelas & Mapel
                </a>
            @endif

            @if(Auth::user()->role === 'guru' || Auth::user()->role === 'admin')
                <div class="small text-uppercase text-muted mt-3 mb-2">Akademik</div>
                <a href="{{ route('nilai.index') }}" 
                   class="text-white d-block mb-2 text-decoration-none {{ Request::is('nilai*') ? 'bg-primary fw-bold rounded p-2 shadow-sm' : '' }}">
                    📝 Input & Validasi Nilai
                </a>
            @endif

            <hr class="bg-secondary mt-4">
            
            <form action="{{ route('logout') }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-danger btn-sm w-100 text-start mt-2">
                    🚪 Logout
                </button>
            </form>
        
        @else
            <a href="/login" class="btn btn-primary btn-sm w-100 mt-2">🔑 Sign In</a>
        @endif
    </div>

    <div class="p-4 w-100 bg-light" style="min-height: 100vh;">
        @yield('content')
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>