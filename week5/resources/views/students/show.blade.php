<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>{{ $student->name }}</title></head>
<body><x-navbar /><h1>{{ $student->name }}</h1><p>Email: {{ $student->email }}</p><p>Phone: {{ $student->phone }}</p><p><a href="{{ route('students.edit', $student) }}">Edit</a></p></body>
</html>
