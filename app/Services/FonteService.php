<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonteService
{
    protected $token;
    protected $url;

    public function __construct()
    {
        $this->token = config('services.fonnte.token');
        $this->url = 'https://api.fonnte.com/send';
    }

    /**
     * Send WhatsApp message
     */
    public function sendMessage($phone, $message)
    {
        try {
            // Format nomor telepon (hapus 0 di awal, tambah 62)
            $phone = $this->formatPhoneNumber($phone);

            $response = Http::withHeaders([
                'Authorization' => $this->token,
            ])->post($this->url, [
                'target' => $phone,
                'message' => $message,
                'countryCode' => '62',
            ]);

            if ($response->successful()) {
                Log::info('WhatsApp sent successfully', [
                    'phone' => $phone,
                    'response' => $response->json()
                ]);
                return true;
            }

            Log::error('WhatsApp send failed', [
                'phone' => $phone,
                'response' => $response->json()
            ]);
            return false;
        } catch (\Exception $e) {
            Log::error('WhatsApp send error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Format phone number to international format
     */
    protected function formatPhoneNumber($phone)
    {
        // Hapus semua karakter non-digit
        $phone = preg_replace('/[^0-9]/', '', $phone);

        // Jika dimulai dengan 0, ganti dengan 62
        if (substr($phone, 0, 1) === '0') {
            $phone = '62' . substr($phone, 1);
        }

        // Jika belum ada kode negara, tambahkan 62
        if (substr($phone, 0, 2) !== '62') {
            $phone = '62' . $phone;
        }

        return $phone;
    }

    /**
     * Send payment confirmation to user
     */
    public function sendPaymentConfirmation($applicant, $payment)
    {
        $message = "🎓 *BKK SMKN 1 Surabaya*\n\n";
        $message .= "Halo *{$applicant->full_name}*,\n\n";
        $message .= "✅ Pembayaran Anda telah kami terima!\n\n";
        $message .= "📋 *Detail Pembayaran:*\n";
        $message .= "• ID Transaksi: #{$payment->id}\n";
        $message .= "• Jumlah: Rp " . number_format($payment->amount, 0, ',', '.') . "\n";
        $message .= "• Tanggal: " . $payment->payment_date->format('d M Y H:i') . "\n";
        $message .= "• Status: *Menunggu Verifikasi*\n\n";
        $message .= "⏳ Pembayaran Anda sedang dalam proses verifikasi oleh admin. Kami akan mengirimkan notifikasi setelah pembayaran diverifikasi.\n\n";
        $message .= "Terima kasih! 🙏";

        return $this->sendMessage($applicant->phone_number, $message);
    }

    /**
     * Send payment status update to user
     */
    public function sendPaymentStatusUpdate($applicant, $payment, $status)
    {
        $message = "🎓 *BKK SMKN 1 Surabaya*\n\n";
        $message .= "Halo *{$applicant->full_name}*,\n\n";

        if ($status === 'approved') {
            $message .= "✅ *Pembayaran Disetujui!*\n\n";
            $message .= "Selamat! Pembayaran Anda telah diverifikasi dan disetujui oleh admin.\n\n";
            $message .= "📋 *Detail Pembayaran:*\n";
            $message .= "• ID Transaksi: #{$payment->id}\n";
            $message .= "• Jumlah: Rp " . number_format($payment->amount, 0, ',', '.') . "\n";
            $message .= "• Status: *DISETUJUI* ✅\n\n";
            $message .= "🎉 Pendaftaran Anda telah lengkap! Silakan login ke dashboard untuk melihat informasi lowongan kerja yang tersedia.\n\n";
            $message .= "Terima kasih telah mendaftar di BKK SMKN 1 Surabaya! 🙏";
        } else {
            $message .= "❌ *Pembayaran Ditolak*\n\n";
            $message .= "Mohon maaf, pembayaran Anda ditolak oleh admin.\n\n";
            $message .= "📋 *Detail Pembayaran:*\n";
            $message .= "• ID Transaksi: #{$payment->id}\n";
            $message .= "• Jumlah: Rp " . number_format($payment->amount, 0, ',', '.') . "\n";
            $message .= "• Status: *DITOLAK* ❌\n\n";
            $message .= "💡 *Kemungkinan Penyebab:*\n";
            $message .= "• Bukti pembayaran tidak jelas\n";
            $message .= "• Nominal tidak sesuai\n";
            $message .= "• Informasi tidak lengkap\n\n";
            $message .= "📞 Silakan hubungi admin untuk informasi lebih lanjut atau lakukan pembayaran ulang.\n\n";
            $message .= "Terima kasih atas pengertiannya. 🙏";
        }

        return $this->sendMessage($applicant->phone_number, $message);
    }

    /**
     * Send notification to admin (optional)
     */
    public function sendAdminNotification($applicant, $payment)
    {
        // Ganti dengan nomor admin
        $adminPhone = config('services.fonnte.admin_phone');

        if (!$adminPhone) {
            return false;
        }

        $message = "🔔 *Notifikasi Admin BKK*\n\n";
        $message .= "📥 *Pembayaran Baru Diterima*\n\n";
        $message .= "👤 *Data Pendaftar:*\n";
        $message .= "• Nama: {$applicant->full_name}\n";
        $message .= "• Email: {$applicant->email}\n";
        $message .= "• No. HP: {$applicant->phone_number}\n";
        $message .= "• Sekolah: {$applicant->school_origin}\n\n";
        $message .= "💰 *Detail Pembayaran:*\n";
        $message .= "• ID Transaksi: #{$payment->id}\n";
        $message .= "• Jumlah: Rp " . number_format($payment->amount, 0, ',', '.') . "\n";
        $message .= "• Tanggal: " . $payment->payment_date->format('d M Y H:i') . "\n\n";
        $message .= "⚠️ Segera verifikasi pembayaran ini melalui dashboard admin.";

        return $this->sendMessage($adminPhone, $message);
    }
}
