<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    private const STUDENTS_PER_PAGE = 10;

    public function index(): View
    {
        return view('student.list');
    }

    public function data(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $search = trim($validated['search'] ?? '');
        $requestedPage = (int) ($validated['page'] ?? 1);
        $query = Student::query();

        if ($search !== '') {
            $query->where(function (Builder $query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $totalStudents = (clone $query)->count();
        $lastPage = max(1, (int) ceil($totalStudents / self::STUDENTS_PER_PAGE));
        $currentPage = min($requestedPage, $lastPage);

        $students = $query
            ->orderBy('id')
            ->skip(($currentPage - 1) * self::STUDENTS_PER_PAGE)
            ->take(self::STUDENTS_PER_PAGE)
            ->get(['id', 'name', 'email', 'phone', 'date_of_birth'])
            ->map(fn (Student $student): array => [
                'id' => $student->id,
                'name' => $student->name,
                'email' => $student->email,
                'phone' => $student->phone,
                'date_of_birth' => $student->date_of_birth?->format('Y-m-d'),
                'age' => $student->age,
            ])
            ->values();

        return response()->json([
            'students' => $students,
            'current_page' => $currentPage,
            'last_page' => $lastPage,
            'per_page' => self::STUDENTS_PER_PAGE,
        ]);
    }

    public function create(): View
    {
        return view('student.create');
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $student = Student::create($request->validated());

        return redirect()
            ->route('students.index')
            ->with('success', "Student {$student->name} created successfully!");
    }

    public function show(Student $student): View
    {
        return view('student.detail', [
            'student' => $student,
        ]);
    }

    public function edit(Student $student): View
    {
        return view('student.edit', [
            'student' => $student,
        ]);
    }

    public function update(
        UpdateStudentRequest $request,
        Student $student
    ): RedirectResponse {
        $student->update($request->validated());

        return redirect()
            ->route('students.show', $student)
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }
}
