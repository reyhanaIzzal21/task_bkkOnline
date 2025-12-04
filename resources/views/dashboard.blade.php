<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BKK Online - SMK Negeri 1 Surabaya</title>

    <!-- Bootstrap & Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    @include('style.index')
</head>

<body class="bg-light">
    @include('header')

    <div class="container py-5 mt-4">

        {{-- Greeting --}}
        <div class="mb-4">
            <h2 class="fw-bold">👋 Welcome, {{ auth()->user()->name }}</h2>
            <p class="text-muted">Layanan BKK Online SMKN 1 Surabaya</p>
        </div>

        {{-- Alert success --}}
        @if (session('success'))
            <div class="alert alert-success shadow-sm">{{ session('success') }}</div>
        @endif

        @if (empty($applicant))

            {{-- Jika belum daftar --}}
            <div class="card shadow-sm border-0 p-4 text-center">
                <h5 class="fw-semibold mb-3">Anda belum melakukan pendaftaran BKK</h5>
                <p class="text-muted mb-3">Isi data diri Anda untuk memulai proses BKK.</p>
                <a href="{{ route('applicants.create') }}" class="btn btn-primary px-4">
                    <i class="fa-solid fa-user-plus me-2"></i>Daftar Sekarang
                </a>
            </div>
        @else
            <div class="row g-4">

                {{-- Card Profile --}}
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 rounded-3 h-100">
                        <div class="card-header bg-primary text-white fw-semibold">
                            <i class="fa-solid fa-id-card-clip me-2"></i> Profile Pendaftar
                        </div>
                        <div class="card-body">
                            <p class="mb-1"><strong>Nama:</strong> {{ $applicant->full_name }}</p>
                            <p class="mb-1"><strong>Email:</strong> {{ $applicant->email }}</p>
                            <p class="mb-1"><strong>Telepon:</strong> {{ $applicant->phone_number }}</p>
                        </div>
                        <div class="card-footer bg-white border-0">
                            <a href="{{ route('applicants.edit', $applicant->id) }}"
                                class="btn btn-outline-primary w-100">
                                <i class="fa-solid fa-pen-to-square me-1"></i> Edit Profile & Data Pendaftaran
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Card Status --}}
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 rounded-3 h-100">
                        <div class="card-header bg-success text-white fw-semibold">
                            <i class="fa-solid fa-clipboard-check me-2"></i> Status Pendaftaran
                        </div>
                        <div class="card-body">
                            <p><strong>Asal Sekolah:</strong> {{ $applicant->school_origin }}</p>
                            <p><strong>Pengalaman:</strong> {{ $applicant->experience ?? '-' }}</p>
                            <p><strong>Alamat:</strong> {{ $applicant->address }}</p>
                        </div>
                    </div>
                </div>

                {{-- Card Pembayaran --}}
                <div class="col-12">
                    <div class="card shadow-sm border-0 rounded-3">
                        <div class="card-header bg-warning fw-semibold">
                            <i class="fa-solid fa-money-bill-wave me-2"></i> Pembayaran Registrasi
                        </div>
                        <div class="card-body">

                            @if (is_null($payment))
                                {{-- Belum bayar --}}
                                <p class="text-muted mb-3">Silahkan lakukan pembayaran untuk melanjutkan proses BKK.</p>

                                <a href="{{ route('payments.create') }}" class="btn btn-warning w-100 fw-semibold">
                                    <i class="fa-solid fa-wallet me-2"></i> Upload Bukti Pembayaran
                                </a>
                            @else
                                {{-- Sudah upload pembayaran --}}
                                <ul class="list-group">
                                    <li class="list-group-item">
                                        <strong>Status:</strong>
                                        <span
                                            class="badge
                                            @if ($payment->status == 'pending') bg-warning text-dark
                                            @elseif ($payment->status == 'approved') bg-success
                                            @else bg-danger @endif
                                        ">
                                            {{ ucfirst($payment->status) }}
                                        </span>
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Jumlah:</strong> Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                    </li>
                                    <li class="list-group-item">
                                        <strong>Tanggal:</strong> {{ $payment->payment_date }}
                                    </li>
                                </ul>

                                @if ($payment->status == 'rejected')
                                    <div class="mt-3">
                                        <a href="{{ route('payments.edit', $payment->id) }}"
                                            class="btn btn-danger w-100">
                                            <i class="fa-solid fa-rotate me-2"></i> Reupload Bukti Pembayaran
                                        </a>
                                    </div>
                                @endif

                            @endif

                        </div>
                    </div>
                </div>

            </div>

        @endif

    </div>

</body>

</html>
