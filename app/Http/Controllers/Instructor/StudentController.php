<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\StudentClass;
use App\Models\ClassModel;

class StudentController extends Controller
{
    /**
     * TAMPILKAN DAFTAR SISWA DALAM KELAS INSTRUKTUR
     */
    public function index()
    {
        $instructorId = Auth::id();

        // Semua kelas milik instruktur
        $classOptions = ClassModel::with('course')
            ->where('instructor_id', $instructorId)
            ->orderBy('day', 'asc')
            ->get();

        // Semua siswa yang terdaftar pada kelas instruktur
        $students = User::where('role', 'siswa')
            ->whereHas('studentClasses.class', function ($q) use ($instructorId) {
                $q->where('instructor_id', $instructorId);
            })
            ->with('studentClasses.class.course')
            ->orderBy('name')
            ->get();

        return view('instructor.students.index', compact('students', 'classOptions'));
    }


    /**
     * SIMPAN SISWA BARU + DAFTARKAN KE CLASS
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'phone'    => 'required|string|max:20',
            'class_id' => 'required|exists:classes,id',
            'status'   => 'required|string',
        ]);

        // Insert user baru (role siswa)
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'role'     => 'siswa',
            'status'   => $request->status,
            'password' => bcrypt('password123'), // default
        ]);

        // Masukkan ke student_class
        StudentClass::create([
            'student_id' => $user->id,
            'class_id'   => $request->class_id,
        ]);

        return back()->with('success', 'Siswa berhasil ditambahkan!');
    }


    /**
     * EDIT SISWA & PINDAHKAN KE CLASS
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'required|string|max:20',
            'class_id' => 'required|exists:classes,id',
        ]);

        $student = User::where('role', 'siswa')->findOrFail($id);

        // Update data user
        $student->update([
            'name'  => $request->name,
            'phone' => $request->phone,
        ]);

        // Update relasi student_class → pindah kelas
        $studentClass = StudentClass::where('student_id', $id)->first();

        if ($studentClass) {
            $studentClass->update([
                'class_id' => $request->class_id
            ]);
        } else {
            // kalau belum ada relasi → buat baru
            StudentClass::create([
                'student_id' => $id,
                'class_id'   => $request->class_id
            ]);
        }

        return back()->with('success', 'Data siswa berhasil diperbarui!');
    }


    /**
     * HAPUS SISWA DARI CLASS (TIDAK HAPUS AKUN)
     */
    public function destroy($id)
    {
        $studentClass = StudentClass::where('student_id', $id)->first();

        if ($studentClass) {
            $studentClass->delete();
        }

        return back()->with('success', 'Siswa berhasil dihapus dari kelas.');
    }
}
