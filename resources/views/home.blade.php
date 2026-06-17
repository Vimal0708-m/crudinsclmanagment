<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-5">

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Student List</h2>
        <a href="{{ route('home.create') }}" class="btn btn-primary">+ Add Student</a>
    </div>

    <table class="table table-bordered">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Age</th>
                <th>Father Name</th>
                <th>Mother Name</th>
                <th>Citizenship No</th>
                <th>Salary</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($home as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->age }}</td>
                    <td>{{ $student->fatherName }}</td>
                    <td>{{ $student->motherName }}</td>
                    <td>{{ $student->citizenshipNO }}</td>
                    <td>{{ $student->salary }}</td>
                    <td>

                        <a href="{{ route('home.edit', $student) }}" class="btn btn-warning btn-sm">Edit</a>

                        <form action="{{ route('home.destroy', $student) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Are you sure you want to delete this student?')">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty

                <tr>
                    <td colspan="8" class="text-center text-muted">No students found. Add one!</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
</body>
</html>
