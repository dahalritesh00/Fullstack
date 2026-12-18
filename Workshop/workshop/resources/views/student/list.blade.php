<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="/students/create" class="btn">Create Student</a>
    <a href="/courses">Courses</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Date of Birth</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        @forelse($students as $student)
            <tr>
                <td>{{ $student->id }}</td>
                <td>{{ $student->name }}</td>
                <td>{{ $student->email }}</td>
                <td>{{ $student->phone }}</td>
                <td>{{ $student->address }}</td>
                <td>{{ $student->date_of_birth }}</td>
                <td>
                    <a href="/students/{{ $student->id }}">View</a>
                    <a href="/students/{{ $student->id }}/edit">Edit</a>
                    <x-delete-form :action="'/students/' . $student->id" />
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">No students found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</x-layouts.app>