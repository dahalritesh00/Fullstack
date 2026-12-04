<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Edit student</title></head>
<body><x-navbar /><h1>Edit student</h1>
<form method="POST" action="{{ route('students.update', $student) }}">@csrf @method('PUT') @include('students.form')<button type="submit">Update</button></form>
</body></html>
