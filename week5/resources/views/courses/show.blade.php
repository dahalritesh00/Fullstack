<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $course->name }}</title></head>
<body>
    <x-navbar />
    <h1>{{ $course->name }}</h1>
    <p>Duration: {{ $course->duration }}</p>
    <p>Fee: ${{ $course->fee }}</p>
    <p>Difficulty: {{ $course->difficulty }}</p>
    <p><a href="{{ route('courses.edit', $course) }}">Edit</a></p>
</body>
</html>
