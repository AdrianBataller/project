<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Show dashboard
    public function index()
    {
        // Simulated student list (no database)
        $students = session('students', [
            ['id' => 1, 'name' => 'Juan Dela Cruz', 'course' => 'BSIT'],
            ['id' => 2, 'name' => 'Maria Santos', 'course' => 'BSCS'],
        ]);

        return view('dashboard', compact('students'));
    }

    // Fake login (no database)
    public function fakeLogin(Request $request)
    {
        return redirect('/dashboard')->with('success', 'Welcome, '.$request->email.'!');
    }

    // Add student
    public function addStudent(Request $request)
    {
        $students = session('students', []);
        $id = count($students) + 1;

        $students[] = [
            'id' => $id,
            'name' => $request->name,
            'course' => $request->course,
        ];

        session(['students' => $students]);

        return redirect('/dashboard')->with('success', 'Student added successfully!');
    }

    // Delete student
    public function deleteStudent($id)
    {
        $students = session('students', []);
        $students = array_filter($students, fn($s) => $s['id'] != $id);

        session(['students' => $students]);

        return redirect('/dashboard')->with('success', 'Student deleted successfully!');
    }

    // Edit student
    public function editStudent(Request $request, $id)
    {
        $students = session('students', []);
        foreach ($students as &$student) {
            if ($student['id'] == $id) {
                $student['name'] = $request->name;
                $student['course'] = $request->course;
                break;
            }
        }

        session(['students' => $students]);

        return redirect('/dashboard')->with('success', 'Student updated successfully!');
    }
}

