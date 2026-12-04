<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Display student page
    public function index()
    {
        return view('student.list');
    }

    // Load student data with search and pagination
    public function data(Request $request)
    {
        // Get search keyword
        $search = $request->input('search', '');

        // Get requested page
        $page = max(1, (int) $request->input('page', 1));

        // Students per page
        $perPage = 10;

        // Create student query
        $students = Student::query();

        // Apply search condition
        if ($search) {

            $students->where(function ($query) use ($search) {

                $query->where('name', 'like', '%' . $search . '%')
                      ->orWhere('email', 'like', '%' . $search . '%')
                      ->orWhere('phone', 'like', '%' . $search . '%');

            });

        }

        // Count total students
        $totalStudents = $students->count();

        // Calculate last page
        $lastPage = max(1, (int) ceil($totalStudents / $perPage));

        // Make sure requested page is valid
        $page = min($page, $lastPage);

        // Get students for requested page
        $students = $students->orderBy('id')
                             ->skip(($page - 1) * $perPage)
                             ->take($perPage)
                             ->get();

        // Return JSON response
        return response()->json([

            'students' => $students,

            'current_page' => $page,

            'last_page' => $lastPage

        ]);
    }

    // Show create form
    public function create()
    {
        return view('student.create');
    }

    // Store a new student
    public function store(Request $request)
    {
        $student = Student::create(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    // Display a student
    public function show(Student $student)
    {
        return view('student.detail', ['student' => $student]);
    }

    // Show edit form
    public function edit(Student $student)
    {
        return view('student.edit', ['student' => $student]);
    }

    // Update a student
    public function update(Request $request, Student $student)
    {
        $student->update(
            $request->validate($this->rules($student))
        );

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    // Delete a student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    // Validation rules
    private function rules(?Student $student = null): array
    {
        return [
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('students')->ignore($student?->id),
            ],

            'phone' => 'required|string|max:20',

            'address' => 'nullable|string|max:500',

            'date_of_birth' => 'nullable|date',
        ];
    }
}
