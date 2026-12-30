<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $students = Student::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%' . $search . '%')
                        ->orWhere('email', 'like', '%' . $search . '%')
                        ->orWhere('department', 'like', '%' . $search . '%');
                });
            })
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'search' => $search,
            'studentCount' => Student::count(),
            'departmentCount' => Student::distinct()->count('department'),
            'latestStudent' => Student::latest()->first(),
        ]);
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());
        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student added successfully.');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate($this->rules($student));
        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student information updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }

    private function rules(?Student $student = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => [
                'required', 'email', 'max:255',
                $student
                    ? Rule::unique('students', 'email')->ignore($student->id)
                    : Rule::unique('students', 'email'),
            ],
            'department' => ['required', 'string', 'max:100'],
        ];
    }
}
