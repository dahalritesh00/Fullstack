<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'duration' => ['required', 'string', 'max:100'],
            'fee' => ['required', 'numeric', 'min:0'],
            'difficulty' => ['required', 'string', 'max:50'],
        ];
    }

    public function index(Request $request)
    {
        $user = $request->user();

        $courses = $user->role === 'admin'
            ? Course::latest()->get()
            : $user->courses()->latest()->get();

        return view('courses.list', compact('courses'));
    }

    public function create()
    {
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        // Owner comes from the authenticated user, never from the browser
        $request->user()->courses()->create($validated);

        return redirect()->route('courses.index')->with('success', 'Course created.');
    }

    public function show(Course $course)
    {
        Gate::authorize('manage-course', $course);
        return view('courses.show', compact('course'));
    }

    public function edit(Course $course)
    {
        Gate::authorize('manage-course', $course);
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->update($request->validate($this->rules()));

        return redirect()->route('courses.index')->with('success', 'Course updated.');
    }

    public function destroy(Course $course)
    {
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()->route('courses.index')->with('success', 'Course deleted.');
    }
}