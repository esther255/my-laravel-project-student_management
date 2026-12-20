<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Show the registration page. (GET /students/create)
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Receive the submitted data and save it with Eloquent. (POST /students/store)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_name'        => 'required|string|max:100',
            'registration_number' => 'required|string|max:50',
            'email'               => 'required|email|max:100',
            'gender'              => 'required|in:Male,Female',
        ]);

        Student::create($validated);

        return redirect('/students')->with('success', 'Student registered successfully!');
    }

    /**
     * Retrieve all students and display them. (GET /students)
     */
    public function index()
    {
        $students = Student::all();

        return view('students', compact('students'));
    }
}
