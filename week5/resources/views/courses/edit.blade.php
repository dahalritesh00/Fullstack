<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit course</title></head>
<body>
    <x-navbar />
    <h1>Edit course</h1>
    <form method="POST" action="{{ route('courses.update', $course) }}">
        @csrf @method('PUT')
        @include('courses.form')
        <button type="submit">Update</button>
    </form>
</body>
</html>
