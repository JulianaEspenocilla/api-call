<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Data Viewer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="text-primary fw-bold mb-0">🎓 Student Database</h2>
                
            </div>
            <button class="btn btn-primary" onclick="window.location.reload();">🔄 Refresh List</button>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <table class="table table-hover table-striped mb-0">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" class="ps-4">ID</th>
                            <th scope="col">Full Name</th>
                            <th scope="col">Email Address</th>
                            <th scope="col">Course</th>
                            <th scope="col" class="pe-4">Date Registered</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <th scope="row" class="ps-4">{{ $student->id }}</th>
                                <td class="fw-semibold text-dark">{{ $student->name }}</td>
                                <td class="text-secondary">{{ $student->email }}</td>
                                <td><span class="badge bg-info text-dark fw-bold">{{ $student->course }}</span></td>
                                <td class="pe-4 text-muted small">{{ $student->created_at ? $student->created_at->format('M d, Y g:i A') : 'N/A' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <p class="mb-0 fs-5">📭 Walang laman ang database.</p>
                                    <p class="small text-muted">Subukan mong mag-POST (mag-add) gamit ang Thunder Client tapos i-refresh ito!</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>