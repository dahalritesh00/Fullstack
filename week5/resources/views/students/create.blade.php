<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Create student</title></head>
<body><x-navbar /><h1>Create student</h1>
<form method="POST" action="{{ route('students.store') }}">@csrf @include('students.form')<button type="submit">Create</button></form>
</body></html>
