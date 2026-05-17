<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\Student;
use App\Models\Course;
use App\Models\Event;

class HomeController extends Controller
{
    public function index()
    {
        $teachers = Teacher::select('id', 'name', 'branch')->get();
        $students = Student::select('id', 'name')->get();
        $studentPreview = $students->take(30);
        $courses = Course::select('id', 'title')->get();
        $coursePreview = $courses->take(10);
        $events = Event::select('id', 'title', 'location')->get();

        return view('home', compact('teachers', 'students', 'studentPreview', 'courses', 'coursePreview', 'events'));
    }
}
