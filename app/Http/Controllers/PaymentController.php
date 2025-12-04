<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Applicant;
use App\Services\FonteService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    protected $fonteService;

    public function __construct(FonteService $fonteService)
    {
        $this->fonteService = $fonteService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $applicant = Applicant::where('user_id', auth()->id())->firstOrFail();
        $payments = $applicant->payments()->latest()->get();

        return view('dashboard.payment.index', compact('payments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $applicant = Applicant::where('user_id', auth()->id())->first();

        if (! $applicant) {
            return redirect()->route('dashboard')->with('error', 'Anda belum terdaftar. Silakan daftar terlebih dahulu.');
        }

        if ($applicant->payments()->where('status', 'pending')->exists()) {
            return redirect()->route('dashboard')->with('success', 'Anda memiliki pembayaran yang sedang menunggu konfirmasi.');
        }

        return view('dashboard.payment.create', compact('applicant'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $applicant = Applicant::where('user_id', auth()->id())->firstOrFail();

        $validated = $request->validate([
            'amount' => 'required|integer|min:0',
            'proof' => 'nullable|image|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        // Handle file upload
        if ($request->hasFile('proof')) {
            $path = $request->file('proof')->store('payments', 'public');
            $validated['proof'] = $path;
        }

        $validated['applicant_id'] = $applicant->id;
        $validated['payment_date'] = now();
        $validated['status'] = 'pending';

        $payment = Payment::create($validated);

        // 🔥 Kirim notifikasi WhatsApp ke user
        $this->fonteService->sendPaymentConfirmation($applicant, $payment);

        // 🔥 Kirim notifikasi ke admin (opsional)
        $this->fonteService->sendAdminNotification($applicant, $payment);

        return redirect()->route('dashboard')->with('success', 'Pembayaran berhasil dikirim! Notifikasi telah dikirim ke WhatsApp Anda.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Payment $payment)
    {
        $applicant = Applicant::where('user_id', auth()->id())->first();

        if (! $applicant || $payment->applicant_id !== $applicant->id) {
            abort(403);
        }

        return view('dashboard.payment.show', compact('payment'));
    }
}
