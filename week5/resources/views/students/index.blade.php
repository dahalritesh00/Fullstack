<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Students</title></head>
<body>
    <x-navbar />
    <h1>Students</h1>
    @if (session('success')) <p style="color:green">{{ session('success') }}</p> @endif
    <p><a href="{{ route('students.create') }}">Create student</a></p>
    @forelse ($students as $student)
        <article>
            <h2><a href="{{ route('students.show', $student) }}">{{ $student->name }}</a></h2>
            <p>{{ $student->email }} - {{ $student->phone }}</p>
            <a href="{{ route('students.edit', $student) }}">Edit</a>
            <form method="POST" action="{{ route('students.destroy', $student) }}" style="display:inline">
                @csrf @method('DELETE')
                <button type="submit">Delete</button>
            </form>
        </article>
    @empty
        <p>No students found.</p>
    @endforelse
</body>
</html>
