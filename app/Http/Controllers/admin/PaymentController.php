<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\User;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['student','class.course'])->orderByDesc('created_at')->get();
        return view('admin.payments.index', compact('payments'));
    }

    public function create()
    {
        // siswa (role = Siswa)
        $students = User::where('role', 'Siswa')->orderBy('name')->get();

        // classes with course + times for label
        $classes = ClassModel::with('course')->orderBy('day')->get();

        $methods = ['Transfer','Tunai','Kartu Kredit'];
        $statuses = ['Lunas','Pending','Cicilan'];

        return view('admin.payments.create', compact('students','classes','methods','statuses'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'class_id'   => 'required|exists:classes,id',
            'amount'     => 'required',
            'method'     => ['required', Rule::in(['Transfer','Tunai','Kartu Kredit'])],
            'status'     => ['required', Rule::in(['Lunas','Pending','Cicilan'])],
        ]);

        // clean rupiah format: accept "Rp 2.000.000" or "2000000"
        $rawAmount = $request->amount;
        $numeric = preg_replace('/[^0-9]/','', $rawAmount);
        $amount = (int) $numeric;

        if ($amount <= 0) {
            return back()->withInput()->withErrors(['amount' => 'Jumlah harus lebih besar dari 0']);
        }

        Payment::create([
            'student_id' => $request->student_id,
            'class_id'   => $request->class_id,
            'amount'     => $amount,
            'method'     => $request->method,
            'status'     => $request->status,
            'notes'      => $request->notes,
        ]);

        return redirect()->route('admin.payments.index')->with('success','Pembayaran berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $payment = Payment::findOrFail($id);
        $students = User::where('role','Siswa')->orderBy('name')->get();
        $classes = ClassModel::with('course')->orderBy('day')->get();
        $methods = ['Transfer','Tunai','Kartu Kredit'];
        $statuses = ['Lunas','Pending','Cicilan'];

        return view('admin.payments.edit', compact('payment','students','classes','methods','statuses'));
    }

    public function update(Request $request, $id)
    {
        $payment = Payment::findOrFail($id);

        $request->validate([
            'student_id' => 'required|exists:users,id',
            'class_id'   => 'required|exists:classes,id',
            'amount'     => 'required',
            'method'     => ['required', Rule::in(['Transfer','Tunai','Kartu Kredit'])],
            'status'     => ['required', Rule::in(['Lunas','Pending','Cicilan'])],
        ]);

        $rawAmount = $request->amount;
        $numeric = preg_replace('/[^0-9]/','', $rawAmount);
        $amount = (int) $numeric;

        if ($amount <= 0) {
            return back()->withInput()->withErrors(['amount' => 'Jumlah harus lebih besar dari 0']);
        }

        $payment->update([
            'student_id' => $request->student_id,
            'class_id'   => $request->class_id,
            'amount'     => $amount,
            'method'     => $request->method,
            'status'     => $request->status,
            'notes'      => $request->notes,
        ]);

        return redirect()->route('admin.payments.index')->with('success','Pembayaran berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $payment = Payment::findOrFail($id);
        $payment->delete();

        return redirect()->route('admin.payments.index')->with('success','Pembayaran berhasil dihapus!');
    }
}
