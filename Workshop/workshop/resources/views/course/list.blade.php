<x-layouts.app title="Courses">
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>
    <p id="course-search-error" class="error" role="alert" hidden></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                @if(auth()->user()->role === 'admin')
                    <th>Owner</th>
                @endif
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
        @forelse($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->name }}</td>
                <td>{{ $course->duration }} weeks</td>
                <td>{{ number_format($course->fee, 2) }}</td>
                <td>{{ $course->difficulty }}</td>
                <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                @if(auth()->user()->role === 'admin')
                    <td>{{ $course->user->name }}</td>
                @endif
                <td>
                    <a href="{{ route('courses.show', $course) }}">View</a>
                    <a href="{{ route('courses.edit', $course) }}">Edit</a>
                    <x-delete-form :action="route('courses.destroy', $course)" />
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="{{ auth()->user()->role === 'admin' ? 8 : 7 }}">No courses found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const searchInput = document.querySelector('#course-search');
            const courseResults = document.querySelector('#course-results');
            const searchError = document.querySelector('#course-search-error');
            const searchUrl = @json(route('courses.search'));
            const isAdmin = @json(auth()->user()->role === 'admin');
            let searchTimeout;
            let courseController = null;

            function escapeHtml(value) {
                const replacements = {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;',
                };

                return String(value ?? '').replace(/[&<>"']/g, character => replacements[character]);
            }

            function buildCourseRow(course) {
                const id = escapeHtml(encodeURIComponent(String(course.id)));
                const csrfToken = escapeHtml(
                    document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') ?? ''
                );
                const ownerCell = isAdmin
                    ? `<td>${escapeHtml(course.user?.name)}</td>`
                    : '';

                return `
                    <tr>
                        <td>${escapeHtml(course.id)}</td>
                        <td>${escapeHtml(course.name)}</td>
                        <td>${escapeHtml(course.duration)} weeks</td>
                        <td>${escapeHtml(Number(course.fee).toFixed(2))}</td>
                        <td>${escapeHtml(course.difficulty)}</td>
                        <td>${course.is_active ? 'Yes' : 'No'}</td>
                        ${ownerCell}
                        <td>
                            <a href="/courses/${id}">View</a>
                            <a href="/courses/${id}/edit">Edit</a>
                            <form action="/courses/${id}" method="POST" class="inline-form"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                `;
            }

            async function searchCourses(search) {
                courseController?.abort();
                courseController = new AbortController();
                const controller = courseController;
                const params = new URLSearchParams({ search });

                try {
                    const response = await fetch(`${searchUrl}?${params}`, {
                        headers: { Accept: 'application/json' },
                        signal: controller.signal,
                    });

                    if (!response.ok) {
                        throw new Error(`Course search failed with status ${response.status}.`);
                    }

                    const courses = await response.json();
                    if (!Array.isArray(courses)) {
                        throw new Error('The course search response was invalid.');
                    }

                    courseResults.innerHTML = courses.length
                        ? courses.map(buildCourseRow).join('')
                        : `<tr><td colspan="${isAdmin ? 8 : 7}">No courses found.</td></tr>`;
                    searchError.hidden = true;
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error('Course search failed:', error);
                    searchError.textContent = 'Unable to search courses. Please try again.';
                    searchError.hidden = false;
                }
            }

            searchInput.addEventListener('input', () => {
                clearTimeout(searchTimeout);
                courseController?.abort();
                searchError.hidden = true;
                searchTimeout = setTimeout(() => searchCourses(searchInput.value.trim()), 300);
            });
        });
    </script>
</x-layouts.app>