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


    <div class="container py-5 mt-5">
        <h3 class="mb-4">Pembayaran Pendaftaran</h3>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card p-4 shadow-sm">
            <form action="{{ route('payments.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label for="amount" class="form-label">Jumlah Pembayaran (Rp)</label>
                    <input type="number" name="amount" id="amount"
                        class="form-control @error('amount') is-invalid @enderror" value="{{ old('amount') }}" required>
                    @error('amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="proof" class="form-label">Upload Bukti Pembayaran (jpg/png/pdf) - opsional</label>
                    <input type="file" name="proof" id="proof"
                        class="form-control @error('proof') is-invalid @enderror">
                    @error('proof')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button class="btn btn-primary" type="submit">Kirim Pembayaran</button>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>

</body>

</html>
