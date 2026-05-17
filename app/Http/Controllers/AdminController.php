<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Student;
use App\Models\Course;
use App\Models\Event;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $teachers = Teacher::all();
        $students = Student::all();
        $courses = Course::all();
        $events = Event::all();

        return view('admin.dashboard', compact('teachers', 'students', 'courses', 'events'));
    }

    public function editTeacher(Teacher $teacher)
    {
        return view('admin.teachers.edit', compact('teacher'));
    }

    public function updateTeacher(Request $request, Teacher $teacher)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'branch' => ['nullable', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:teachers,email,' . $teacher->id],
        ]);

        $teacher->update($data);

        return redirect()->route('admin.dashboard')->with('status', __('Teacher updated'));
    }

    public function destroyTeacher(Teacher $teacher)
    {
        $teacher->delete();
        return redirect()->route('admin.dashboard')->with('status', __('Teacher deleted'));
    }

    public function editStudent(Student $student)
    {
        return view('admin.students.edit', compact('student'));
    }

    public function updateStudent(Request $request, Student $student)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'student_number' => ['required', 'string', 'max:50', 'unique:students,student_number,' . $student->id],
            'email' => ['required', 'email', 'max:255', 'unique:students,email,' . $student->id],
        ]);

        $student->update($data);

        return redirect()->route('admin.dashboard')->with('status', __('Student updated'));
    }

    public function destroyStudent(Student $student)
    {
        $student->delete();
        return redirect()->route('admin.dashboard')->with('status', __('Student deleted'));
    }
}