@extends('admin.layouts.app')

@section('content')
    <!-- Main Content -->
    <div class="col-md-9 col-lg-10 main-content">
        <div class="header-section">
            <div>
                <h1>Daftar Pendaftar BKK</h1>

                <p class="text-muted mb-0">Total: <strong>{{ $applicants->count() }} peserta</strong></p>
            </div>
            <input type="text" class="form-control search-box" id="searchInput" placeholder="Cari nama atau email...">
        </div>

        @if ($applicants->isEmpty())
            <div class="table-container">
                <div class="empty-state">
                    <i class="fas fa-inbox"></i>
                    <h5>Belum ada pendaftar</h5>
                    <p>Saat ini tidak ada data pendaftar yang tersedia</p>
                </div>
            </div>
        @else
            <div class="table-container">
                <table class="table table-hover" id="applicantsTable">
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Nama Lengkap</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Asal Sekolah</th>
                            <th>Jenis Kelamin</th>
                            <th>Status Pembayaran</th>
                            <th style="width: 150px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($applicants as $index => $applicant)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <strong>{{ $applicant->full_name }}</strong>
                                    <br>
                                </td>
                                <td>{{ $applicant->email }}</td>
                                <td>{{ $applicant->phone_number }}</td>
                                <td>{{ $applicant->school_origin }}</td>
                                <td>
                                    @if ($applicant->gender === 'Male')
                                        <span class="badge badge-status badge-male">
                                            <i class="fas fa-mars me-1"></i> Laki-laki
                                        </span>
                                    @else
                                        <span class="badge badge-status badge-female">
                                            <i class="fas fa-venus me-1"></i> Perempuan
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $payment = $applicant->payments()->latest()->first();
                                    @endphp
                                    @if ($payment)
                                        @if ($payment->status === 'approved')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i> Disetujui
                                            </span>
                                        @elseif ($payment->status === 'rejected')
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times-circle me-1"></i> Ditolak
                                            </span>
                                        @else
                                            <span class="badge bg-warning">
                                                <i class="fas fa-clock me-1"></i> Menunggu
                                            </span>
                                        @endif
                                    @else
                                        <span class="badge bg-secondary">Belum ada pembayaran</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($payment)
                                        <form action="{{ route('applicants.updatePaymentStatus', $applicant->id) }}"
                                            method="POST" style="display:inline-block;">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="btn btn-sm btn-outline-warning btn-action"
                                                title="{{ $payment->status === 'approved' ? 'Tolak' : 'Setujui' }}">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </form>
                                    @endif
                                    <form action="{{ route('applicants.destroy', $applicant->id) }}" method="POST"
                                        style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger btn-action"
                                            title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="m-4">
                {{ $applicants->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
    </div>
    </div>
@endsection

@section('script')
    <script>
        // Live search functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            const searchValue = this.value.toLowerCase();
            const tableRows = document.querySelectorAll('#applicantsTable tbody tr');

            tableRows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchValue) ? '' : 'none';
            });
        });
    </script>
@endsection
