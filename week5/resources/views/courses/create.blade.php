<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Create course</title></head>
<body>
    <x-navbar />
    <h1>Create course</h1>
    <form method="POST" action="{{ route('courses.store') }}">
        @csrf
        @include('courses.form')
        <button type="submit">Create</button>
    </form>
</body>
</html>
