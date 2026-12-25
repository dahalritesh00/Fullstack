<x-layouts.app title="Students">
    <h1>Students</h1>
    <a href="/students/create" class="btn">Create Student</a>
    <a href="/courses">Courses</a>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search students..."
        >
    </div>
    <p id="student-data-error" class="error" role="alert" hidden></p>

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
        <tbody id="student-table-body"></tbody>
    </table>

    <div id="student-pagination" class="pagination-controls">
        <button type="button" id="student-previous" class="btn" disabled>Previous</button>
        <span id="student-page" aria-live="polite">Page 1</span>
        <button type="button" id="student-next" class="btn" disabled>Next</button>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const studentSearch = document.querySelector('#student-search');
            const studentTableBody = document.querySelector('#student-table-body');
            const studentError = document.querySelector('#student-data-error');
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            const studentPageLabel = document.querySelector('#student-page');
            const studentsUrl = @json(route('students.data'));
            let currentStudentPage = 1;
            let lastStudentPage = 1;
            let studentController = null;
            let searchTimeout;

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

            function renderStudents(data) {
                if (data.students.length === 0) {
                    return '<tr><td colspan="7">No students found.</td></tr>';
                }

                return data.students.map(student => {
                    const id = escapeHtml(encodeURIComponent(String(student.id)));

                    return `
                        <tr>
                            <td>${escapeHtml(student.id)}</td>
                            <td>${escapeHtml(student.name)}</td>
                            <td>${escapeHtml(student.email)}</td>
                            <td>${escapeHtml(student.phone)}</td>
                            <td>${escapeHtml(student.address)}</td>
                            <td>${escapeHtml(student.date_of_birth)}</td>
                            <td>
                                <a href="/students/${id}">View</a>
                                <a href="/students/${id}/edit">Edit</a>
                            </td>
                        </tr>
                    `;
                }).join('');
            }

            function updateStudentPagination() {
                previousButton.disabled = currentStudentPage === 1;
                nextButton.disabled = currentStudentPage >= lastStudentPage;
                studentPageLabel.textContent = `Page ${currentStudentPage}`;
            }

            async function loadStudents(page = 1) {
                studentController?.abort();
                studentController = new AbortController();
                const controller = studentController;
                const params = new URLSearchParams({ page: String(page) });
                const search = studentSearch.value.trim();

                if (search !== '') {
                    params.set('search', search);
                }

                try {
                    const response = await fetch(`${studentsUrl}?${params}`, {
                        headers: { Accept: 'application/json' },
                        signal: controller.signal,
                    });

                    if (!response.ok) {
                        throw new Error(`Student data request failed with status ${response.status}.`);
                    }

                    const data = await response.json();
                    if (
                        !Array.isArray(data.students)
                        || !Number.isInteger(data.current_page)
                        || !Number.isInteger(data.last_page)
                    ) {
                        throw new Error('The student data response was invalid.');
                    }

                    studentTableBody.innerHTML = renderStudents(data);
                    currentStudentPage = data.current_page;
                    lastStudentPage = data.last_page;
                    updateStudentPagination();
                    studentError.hidden = true;
                } catch (error) {
                    if (error.name === 'AbortError') {
                        return;
                    }

                    console.error('Student data request failed:', error);
                    studentError.textContent = 'Unable to load students. Please try again.';
                    studentError.hidden = false;
                }
            }

            previousButton.addEventListener('click', () => {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

            nextButton.addEventListener('click', () => {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

            studentSearch.addEventListener('input', () => {
                clearTimeout(searchTimeout);
                studentController?.abort();
                studentError.hidden = true;
                searchTimeout = setTimeout(() => loadStudents(1), 300);
            });

            loadStudents(1);
        });
    </script>
</x-layouts.app>