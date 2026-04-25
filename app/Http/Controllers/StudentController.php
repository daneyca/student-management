<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // READ (Display all students)
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // SHOW CREATE FORM
    public function create()
    {
        return view('students.create');
    }

    // STORE DATA
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'full_name' => 'required',
            'course' => 'required',
            'year_level' => 'required',
            'email' => 'required|email'
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Student added successfully');
    }

    // SHOW EDIT FORM
    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    // UPDATE DATA
    public function update(Request $request, $id)
    {
        $request->validate([
            'student_id' => 'required',
            'full_name' => 'required',
            'course' => 'required',
            'year_level' => 'required',
            'email' => 'required|email'
        ]);

        $student = Student::findOrFail($id);
        $student->update($request->all());

        return redirect()->route('students.index')
                         ->with('success', 'Student updated successfully');
    }

    // DELETE DATA
    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')
                         ->with('success', 'Student deleted successfully');
    }
}