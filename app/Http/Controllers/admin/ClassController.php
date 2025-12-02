<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassController extends Controller
{
    public function index()
    {
        $classes = ClassModel::with(['course','instructor'])->orderBy('day')->get();
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        $courses = Course::orderBy('name')->get();
        $instructors = User::where('role', 'Instruktur')->orderBy('name')->get();
        $days = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
        return view('admin.classes.create', compact('courses','instructors','days'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'instructor_id' => 'required|exists:users,id',
            'name' => 'nullable|string|max:255',
            'day' => ['required', Rule::in(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'])],
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:100',
        ]);

        ClassModel::create($request->only(['course_id','instructor_id','name','day','start_time','end_time','room']));

        return redirect()->route('admin.classes.index')->with('success', 'Jadwal kelas berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $class = ClassModel::findOrFail($id);
        $courses = Course::orderBy('name')->get();
        $instructors = User::where('role', 'Instruktur')->orderBy('name')->get();
        $days = ['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'];
        return view('admin.classes.edit', compact('class','courses','instructors','days'));
    }

    public function update(Request $request, $id)
    {
        $class = ClassModel::findOrFail($id);

        $request->validate([
            'course_id' => 'required|exists:courses,id',
            'instructor_id' => 'required|exists:users,id',
            'name' => 'nullable|string|max:255',
            'day' => ['required', Rule::in(['Senin','Selasa','Rabu','Kamis','Jumat','Sabtu','Minggu'])],
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'room' => 'nullable|string|max:100',
        ]);

        $class->update($request->only(['course_id','instructor_id','name','day','start_time','end_time','room']));

        return redirect()->route('admin.classes.index')->with('success', 'Jadwal kelas berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $c = ClassModel::findOrFail($id);
        $c->delete();

        return redirect()->route('admin.classes.index')->with('success', 'Jadwal kelas berhasil dihapus.');
    }
}
