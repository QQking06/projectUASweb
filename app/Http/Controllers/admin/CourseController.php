<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index()
    {
        $courses = Course::with('instructor')->orderBy('id', 'desc')->get();
    $instructors = User::where('role', 'Instruktur')->get();

    return view('admin.courses.index', compact('courses', 'instructors'));
    }

    public function create()
    {
        $instructors = User::where('role', 'Instruktur')->get();
        return view('admin.courses.create', compact('instructors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'duration'      => 'required|string|max:255',
            'price'         => 'required',
            'instructor_id' => 'required|exists:users,id',
        ]);

        // Ubah harga dari "Rp 1.000.000" menjadi angka 1000000
        $cleanPrice = preg_replace('/[^0-9]/', '', $request->price);

        Course::create([
            'name'          => $request->name,
            'duration'      => $request->duration,
            'price'         => $cleanPrice,
            'instructor_id' => $request->instructor_id,
        ]);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Kursus berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $course      = Course::findOrFail($id);
        $instructors = User::where('role', 'Instruktur')->get();

        return view('admin.courses.edit', compact('course', 'instructors'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'          => 'required',
            'duration'      => 'required',
            'price'         => 'required',
            'instructor_id' => 'required|exists:users,id',
        ]);

        $cleanPrice = preg_replace('/[^0-9]/', '', $request->price);

        $course = Course::findOrFail($id);
        $course->update([
            'name'          => $request->name,
            'duration'      => $request->duration,
            'price'         => $cleanPrice,
            'instructor_id' => $request->instructor_id,
        ]);

        return redirect()->route('admin.courses.index')
            ->with('success', 'Kursus berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Course::findOrFail($id)->delete();

        return redirect()->route('admin.courses.index')
            ->with('success', 'Kursus berhasil dihapus!');
    }
}
