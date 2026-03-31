<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    // Show all students
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    // Show form
    public function create()
    {
        return view('students.create');
    }

    // Store data (with validation)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required'
        ]);

        Student::create($request->all());
        return redirect('/students');
    }

    // Edit form show
    public function edit($id)
    {
        $student = Student::find($id);
        return view('students.edit', compact('student'));
    }

    // Update data (with validation)
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'phone' => 'required'
        ]);

        $student = Student::find($id);
        $student->update($request->all());
        return redirect('/students');
    }

    // Delete
    public function destroy($id)
    {
        Student::find($id)->delete();
        return redirect('/students');
    }
}