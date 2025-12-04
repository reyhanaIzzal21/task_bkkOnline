<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $applicants = Applicant::orderBy('id', 'desc')->get();
        return view('welcome', compact('applicants'));
    }

    public function dashboard()
    {
        $applicant = Applicant::where('user_id', auth()->user()->id)->first();
        $payment = null;

        if ($applicant) {
            $payment = $applicant->payments()->latest()->first();
        }

        return view('dashboard', compact('applicant', 'payment'));
    }
}
