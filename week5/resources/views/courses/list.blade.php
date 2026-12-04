<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Courses</title></head>
<body>
    <x-navbar />
    <h1>Courses</h1>
    @if (session('success')) <p style="color:green">{{ session('success') }}</p> @endif
    <p><a href="{{ route('courses.create') }}">Create course</a></p>
    @forelse ($courses as $course)
        <article>
            <h2><a href="{{ route('courses.show', $course) }}">{{ $course->name }}</a></h2>
            <p>{{ $course->duration }} - ${{ $course->fee }} - {{ $course->difficulty }}</p>
            <a href="{{ route('courses.edit', $course) }}">Edit</a>
            <form method="POST" action="{{ route('courses.destroy', $course) }}" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </article>
    @empty
        <p>No courses found.</p>
    @endforelse
</body>
</html>
