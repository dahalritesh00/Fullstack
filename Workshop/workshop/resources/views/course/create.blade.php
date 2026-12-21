<x-layouts.app title="Create Course">
    <h1>Create Course</h1>

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        <x-courses.form :course="$course" />
        <button type="submit" class="btn">Create Course</button>
    </form>

    <a href="{{ route('courses.index') }}">Back to Courses</a>
</x-layouts.app>
