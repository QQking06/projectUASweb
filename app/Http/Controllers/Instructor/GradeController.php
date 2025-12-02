<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Grade;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    public function index()
    {
        // Ambil semua nilai yang diberikan instruktur
        $grades = Grade::with('student')
            ->where('instructor_id', Auth::id())
            ->orderBy('date', 'desc')
            ->get();

        // Ambil semua siswa dari kelas instruktur
        $students = User::where('role', 'siswa')
            ->whereHas('studentClasses.class', function ($q) {
                $q->where('instructor_id', Auth::id());
            })
            ->orderBy('name')
            ->get();

        return view('instructor.grades.index', compact('grades', 'students'));
    }

    public function create()
    {
        // Ambil semua siswa yang terdaftar di kelas instruktur
        $students = User::where('role', 'siswa')
            ->whereHas('studentClasses.class', function ($q) {
                $q->where('instructor_id', Auth::id());
            })
            ->orderBy('name')
            ->get();

        return view('instructor.grades.create', compact('students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:users,id',
            'week'       => 'required|integer',
            'score'      => 'required|integer|min:0|max:100',
            'feedback'   => 'nullable|string',
            'date'       => 'nullable|date'
        ]);

        Grade::create([
            'student_id'   => $request->student_id,
            'instructor_id'=> Auth::id(),
            'week'         => $request->week,
            'score'        => $request->score,
            'feedback'     => $request->feedback,
            'date'         => $request->date ?? now(),
        ]);

        return redirect()->route('instructor.grades')
            ->with('success', 'Nilai berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'week'       => 'required|integer',
        'score'      => 'required|integer|min:0|max:100',
        'feedback'   => 'nullable|string',
        'date'       => 'required|date'
    ]);

    // Pastikan hanya bisa update nilai milik dirinya sendiri
    $grade = Grade::where('id', $id)
        ->where('instructor_id', Auth::id())
        ->firstOrFail();

    $grade->update([
        'week'      => $request->week,
        'score'     => $request->score,
        'feedback'  => $request->feedback,
        'date'      => $request->date,
    ]);

    return redirect()->route('instructor.grades')
        ->with('success', 'Nilai berhasil diperbarui!');
}


public function destroy($id)
{
    // Pastikan instruktur hanya bisa menghapus nilainya sendiri
    $grade = Grade::where('id', $id)
        ->where('instructor_id', Auth::id())
        ->firstOrFail();

    $grade->delete();

    return redirect()->route('instructor.grades')
        ->with('success', 'Nilai berhasil dihapus!');
}

}
