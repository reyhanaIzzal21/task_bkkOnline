<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Services\FonteService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ApplicantController extends Controller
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
        $applicants = Applicant::orderBy('id', 'desc')->paginate(10);
        return view('admin.applicants.index', compact('applicants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.applicant.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:100',
            'family_card_number' => 'required|string|max:20',
            'gender' => ['required', Rule::in(['Male', 'Female'])],
            'school_origin' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:applicants,email',
            'phone_number' => 'required|string|max:20',
            'experience' => 'nullable|string|max:20',
            'address' => 'required|string',
        ]);

        $validated['user_id'] = auth()->id();

        $applicant = Applicant::create($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Pendaftaran berhasil disimpan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Applicant $applicant)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Applicant $applicant)
    {
        // Hanya user pemilik atau admin yang bisa edit
        if (auth()->user()->id !== $applicant->user_id && !auth()->user()->hasRole('admin')) {
            abort(403);
        }
        return view('dashboard.applicant.edit', compact('applicant'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Applicant $applicant)
    {
        // Hanya user pemilik atau admin yang bisa update
        if (auth()->user()->id !== $applicant->user_id && !auth()->user()->hasRole('admin')) {
            abort(403);
        }

        $validated = $request->validate([
            'full_name' => 'required|string|max:100',
            'family_card_number' => 'required|string|max:20',
            'gender' => ['required', Rule::in(['Male', 'Female'])],
            'school_origin' => 'required|string|max:100',
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('applicants', 'email')->ignore($applicant->id),
            ],
            'phone_number' => 'required|string|max:20',
            'experience' => 'nullable|string|max:20',
            'address' => 'required|string',
        ]);

        $validated['user_id'] = auth()->id();

        $applicant->update($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Data pendaftaran berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Applicant $applicant)
    {
        $applicant->delete();
        return redirect()->route('applicants.index')->with('success', 'Data pendaftar berhasil dihapus.');
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus(Applicant $applicant)
    {
        $payment = $applicant->payments()->latest()->first();

        if (!$payment) {
            return redirect()->route('applicants.index')->with('error', 'Pembayaran tidak ditemukan.');
        }

        $newStatus = $payment->status === 'approved' ? 'rejected' : 'approved';
        $payment->update(['status' => $newStatus]);

        // 🔥 Kirim notifikasi WhatsApp ke user
        $this->fonteService->sendPaymentStatusUpdate($applicant, $payment, $newStatus);

        $statusText = $newStatus === 'approved' ? 'disetujui' : 'ditolak';
        return redirect()->route('applicants.index')
            ->with('success', 'Pembayaran berhasil ' . $statusText . '. Notifikasi telah dikirim ke user.');
    }
}
