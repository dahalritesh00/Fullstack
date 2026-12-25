<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $courses = $user->role === 'admin'
            ? Course::with('user')->latest()->get()
            : $user->courses()->latest()->get();

        return view('course.list', ['courses' => $courses]);
    }

    public function search(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $user = $request->user();

        $courses = $user->role === 'admin'
            ? Course::with('user')
            : $user->courses();

        if ($search !== '') {
            $courses->where('name', 'like', '%' . $search . '%');
        }

        return response()->json($courses->latest()->get());
    }

    public function create()
    {
        return view('course.create', ['course' => new Course]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        // Owner comes from the logged-in user, never from the browser
        $course = $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);

        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules()));

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => 'boolean',
        ];
    }
}