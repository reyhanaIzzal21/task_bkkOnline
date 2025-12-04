<div class="container py-5">
    <h3>Detail Pembayaran</h3>
    <div class="card p-4">
        <p><strong>Tanggal:</strong> {{ $payment->payment_date }}</p>
        <p><strong>Jumlah:</strong> Rp {{ number_format($payment->amount, 0, ',', '.') }}</p>
        <p><strong>Status:</strong> {{ ucfirst($payment->status) }}</p>

        @if ($payment->proof)
            <p><strong>Bukti:</strong></p>
            <p><a href="{{ asset('storage/' . $payment->proof) }}" target="_blank">Lihat Bukti Pembayaran</a></p>
        @endif

        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
