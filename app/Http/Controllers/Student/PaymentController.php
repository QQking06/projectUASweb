<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Payment;
use App\Models\ClassModel;

class PaymentController extends Controller
{
    /**
     * Halaman daftar pembayaran siswa
     */
    public function index()
    {
        $studentId = Auth::id();

        $payments = Payment::with('class.course')
            ->where('student_id', $studentId)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student.payments', compact('payments'));
    }

    /**
     * Halaman form pembayaran
     */
    public function create()
    {
        $studentId = Auth::id();

        // Ambil semua kelas yang diikuti siswa
        $classes = ClassModel::whereHas('studentClasses', function ($q) use ($studentId) {
            $q->where('student_id', $studentId);
        })
        ->with('course')
        ->get();

        return view('student.payments-create', compact('classes'));
    }

    /**
     * Simpan pembayaran
     */
    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'amount'   => 'required|integer|min:1000',
            'method'   => 'required|string',
            'receipt'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $fileName = null;

        // upload bukti jika ada
        if ($request->hasFile('receipt')) {
            $fileName = time() . '_' . $request->receipt->getClientOriginalName();
            $request->receipt->storeAs('public/payments', $fileName);
        }

        Payment::create([
            'student_id' => Auth::id(),
            'class_id'   => $request->class_id,
            'amount'     => $request->amount,
            'method'     => $request->method,
            'status'     => 'pending', // default
            'notes'      => $fileName,
        ]);

        return redirect()->route('student.payments')
            ->with('success', 'Pembayaran berhasil dikirim! Menunggu konfirmasi admin.');
    }
}
