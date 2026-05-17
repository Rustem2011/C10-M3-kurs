<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Student;
use App\Models\Course;
use App\Models\Event;

class CategoryController extends Controller
{
    public function index()
    {
        $teachers = Teacher::all();
        $students = Student::all();
        $courses = Course::all();
        $events = Event::all();

        return view('categories.index', compact('teachers', 'students', 'courses', 'events'));
    }
}
