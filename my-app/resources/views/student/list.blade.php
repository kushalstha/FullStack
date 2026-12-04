
<x-layouts.app title="Students">
    <style>
        .student-page {
            max-width: 1180px;
            margin: 0 auto;
            padding: 1rem 0 2.5rem;
        }

        .student-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .student-toolbar h1 {
            margin: 0;
            color: #172033;
            font-size: clamp(1.8rem, 4vw, 2.35rem);
            font-weight: 750;
        }

        .student-card {
            overflow: hidden;
            border: 1px solid #e5e9f2;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(31, 45, 61, 0.08);
        }

        .student-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid #e9edf4;
            background: #fff;
        }

        .student-search {
            width: min(420px, 100%);
            border: 1px solid #ccd4e1;
            border-radius: 9px;
            padding: 0.65rem 0.85rem;
            background: #f9fbfd;
            color: #172033;
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        }

        .student-search:focus {
            border-color: #4f46e5;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12);
        }

        .student-table {
            width: 100%;
            margin: 0;
            border-collapse: collapse;
        }

        .student-table th {
            padding: 0.9rem 1.1rem;
            border-bottom: 1px solid #dde4ef;
            background: #f3f6fb;
            color: #252d3d;
            font-size: 0.78rem;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .student-table td {
            padding: 0.95rem 1.1rem;
            border-bottom: 1px solid #edf0f5;
            color: #394150;
            vertical-align: middle;
        }

        .student-table tbody tr {
            transition: background 0.15s ease;
        }

        .student-table tbody tr:hover {
            background: #fafbff;
        }

        .student-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .student-actions {
            display: flex;
            align-items: center;
            gap: 0.45rem;
            white-space: nowrap;
        }

        .student-actions .btn {
            min-width: 58px;
            padding: 0.38rem 0.65rem;
            font-size: 0.82rem;
        }

        .student-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.9rem 1.25rem;
            border-top: 1px solid #e9edf4;
            background: #fbfcfe;
        }

        .student-pagination {
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .student-pagination button {
            min-width: 82px;
        }

        #page-info {
            color: #657087;
            font-size: 0.9rem;
            font-weight: 600;
        }

        .student-state {
            height: 96px;
            color: #657087;
            text-align: center;
        }

        @media (max-width: 720px) {
            .student-page {
                padding-top: 0.25rem;
            }

            .student-toolbar,
            .student-card-header,
            .student-footer {
                align-items: stretch;
                flex-direction: column;
            }

            .student-toolbar .btn,
            .student-search,
            .student-pagination button {
                width: 100%;
            }

            .student-card-header,
            .student-footer {
                padding: 0.9rem;
            }

            .student-pagination {
                display: grid;
                grid-template-columns: 1fr 1fr;
            }

            #page-info {
                grid-column: 1 / -1;
                grid-row: 1;
                text-align: center;
            }

            #previous-page {
                grid-row: 2;
            }

            #next-page {
                grid-row: 2;
            }

            .student-table th,
            .student-table td {
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }
        }
    </style>

    <main class="student-page">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="student-toolbar">
            <h1>Students</h1>
            <a href="{{ route('students.create') }}" class="btn btn-primary px-3">
                Create Student
            </a>
        </div>

        <section class="student-card" aria-label="Student directory">
            <div class="student-card-header">
                <input
                    type="search"
                    id="student-search"
                    class="student-search"
                    placeholder="Search students by name, email or phone..."
                    aria-label="Search students"
                >
            </div>

            <div class="table-responsive">
                <table class="student-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody id="student-table-body">
                        <tr>
                            <td colspan="5" class="student-state">Loading students...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="student-footer">
                <span id="page-info">Page 1 of 1</span>

                <div class="student-pagination">
                    <button type="button" id="previous-page" class="btn btn-outline-secondary" disabled>Previous</button>
                    <button type="button" id="next-page" class="btn btn-outline-secondary">Next</button>
                </div>
            </div>
        </section>
    </main>

    <script>
        let currentPage = 1;
        let lastPage = 1;
        let searchTimeout;
        let controller = null;

        const searchInput = document.getElementById('student-search');
        const tableBody = document.getElementById('student-table-body');
        const previousButton = document.getElementById('previous-page');
        const nextButton = document.getElementById('next-page');
        const pageInfo = document.getElementById('page-info');

        function escapeHTML(value) {
            return String(value ?? '').replace(/[&<>"']/g, function (character) {
                return {
                    '&': '&amp;',
                    '<': '&lt;',
                    '>': '&gt;',
                    '"': '&quot;',
                    "'": '&#039;'
                }[character];
            });
        }

        async function loadStudents(page = 1) {
            if (controller) {
                controller.abort();
            }

            controller = new AbortController();

            const search = searchInput.value;

            const params = new URLSearchParams({
                search: search,
                page: page
            });

            tableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="student-state">Loading students...</td>
                </tr>
            `;

            try {
                const response = await fetch(
                    `{{ route('students.data') }}?${params}`,
                    {
                        signal: controller.signal
                    }
                );

                if (!response.ok) {
                    throw new Error('Failed to load students.');
                }

                const data = await response.json();

                currentPage = data.current_page;
                lastPage = data.last_page;

                displayStudents(data.students);
                updatePagination();

            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="student-state">Error loading students. Please try again.</td>
                    </tr>
                `;

                console.error(error);
            }
        }

        function displayStudents(students) {
            if (students.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="5" class="student-state">No students found.</td>
                    </tr>
                `;
                return;
            }

            tableBody.innerHTML = students.map(student => `
                <tr>
                    <td>${escapeHTML(student.id)}</td>
                    <td>${escapeHTML(student.name)}</td>
                    <td>${escapeHTML(student.email)}</td>
                    <td>${escapeHTML(student.phone)}</td>

                    <td>
                        <div class="student-actions">
                        <a href="/students/${encodeURIComponent(student.id)}" class="btn btn-sm btn-outline-primary">View</a>

                        <a href="/students/${encodeURIComponent(student.id)}/edit" class="btn btn-sm btn-outline-secondary">Edit</a>

                        <form
                            action="/students/${encodeURIComponent(student.id)}"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this student?')"
                        >
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </form>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function updatePagination() {
            pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;

            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;
        }

        previousButton.addEventListener('click', function () {
            if (currentPage > 1) {
                loadStudents(currentPage - 1);
            }
        });

        nextButton.addEventListener('click', function () {
            if (currentPage < lastPage) {
                loadStudents(currentPage + 1);
            }
        });

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 500);
        });

        loadStudents(1);
    </script>
</x-layouts.app>
