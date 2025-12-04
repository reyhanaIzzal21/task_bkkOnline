<!-- Sidebar -->
<div class="col-md-3 col-lg-2 sidebar p-4">
    <div class="mb-4">
        <h5 class="fw-bold mb-3">BKK Admin</h5>
    </div>
    <nav class="nav flex-column">
        <a href="{{ route('admin.dashboard') }}" class="nav-link">
            <i class="fas fa-home me-2"></i> Home
        </a>
        <a href="{{ route('applicants.index') }}" class="nav-link">
            <i class="fas fa-users me-2"></i> Daftar Pendaftar
        </a>
        {{-- <a href="#" class="nav-link">
            <i class="fas fa-briefcase me-2"></i> Lowongan Kerja
        </a>
        <a href="#" class="nav-link">
            <i class="fas fa-file-contract me-2"></i> Laporan
        </a> --}}
        <hr style="border-color: rgba(255, 255, 255, 0.2);">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link"
                style="border: none; background: none; cursor: pointer; width: 100%; text-align: left;">
                <i class="fas fa-sign-out-alt me-2"></i> Logout
            </button>
        </form>
    </nav>
</div>
