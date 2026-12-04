
<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}" class="btn">
        Create Course
    </a>

    <!-- Search Courses -->
    <div class="form-group">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <!-- Courses Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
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

                    <td>
                        <a href="{{ route('courses.show', $course) }}">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course) }}">
                            Edit
                        </a>

                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>

            @endforelse

        </tbody>
    </table>

    <!-- Course Search JavaScript -->
    <script>

        const searchInput = document.querySelector('#course-search');

        const courseResults = document.querySelector('#course-results');

        let searchTimeout;

        let courseController = null;


        // Search courses using Fetch API
        async function searchCourses(search) {

            // Abort previous request
            if (courseController) {
                courseController.abort();
            }

            // Create new controller
            courseController = new AbortController();

            const params = new URLSearchParams();

            params.append('search', search);

            const url = `{{ route('courses.search') }}?${params.toString()}`;

            try {

                const response = await fetch(url, {
                    signal: courseController.signal,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                if (!response.ok) {
                    throw new Error('Failed to search courses');
                }

                const courses = await response.json();

                if (courses.length === 0) {

                    courseResults.innerHTML = `
                        <tr>
                            <td colspan="7">No courses found.</td>
                        </tr>
                    `;

                    return;
                }

                courseResults.innerHTML = courses.map(buildTableRow).join('');

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">
                            Something went wrong. Please try again.
                        </td>
                    </tr>
                `;

            }

        }


        // Escape HTML values
        function escapeHtml(value) {

            return String(value ?? '').replace(/[&<>"']/g, function(char) {

                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[char];

            });

        }


        // Create course table rows
        function buildTableRow(course) {

            const id = encodeURIComponent(course.id);

            const csrfToken = '{{ csrf_token() }}';

            return `

                <tr>

                    <td>${escapeHtml(course.id)}</td>

                    <td>${escapeHtml(course.name)}</td>

                    <td>${escapeHtml(course.duration)} weeks</td>

                    <td>${Number(course.fee).toFixed(2)}</td>

                    <td>${escapeHtml(course.difficulty)}</td>

                    <td>${course.is_active ? 'Yes' : 'No'}</td>

                    <td>

                        <a href="/courses/${id}">View</a>

                        <a href="/courses/${id}/edit">Edit</a>

                        <form action="/courses/${id}"
                              method="POST"
                              style="display:inline"
                              onsubmit="return confirm('Are you sure you want to delete this course?')">

                            <input type="hidden" name="_token" value="${csrfToken}">

                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="btn">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            `;

        }


        // Debouncing
        searchInput.addEventListener('input', function() {

            clearTimeout(searchTimeout);

            const search = this.value;

            searchTimeout = setTimeout(function() {

                searchCourses(search);

            }, 500);

        });

    </script>

</x-layouts.app>
