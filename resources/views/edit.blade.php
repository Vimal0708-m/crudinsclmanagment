<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Student</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body>

<div class="container py-5">
    <h2 class="mb-4">Edit Student</h2>

    <form action="{{ route('home.update', $home) }}" method="POST">
        @csrf
        @method('PUT')

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input
                type="text"
                class="form-control @error('name') is-invalid @enderror"
                id="name"
                name="name"
                value="{{ old('name', $home->name) }}"
            >
            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="age" class="form-label">Age</label>
            <input
                type="number"
                class="form-control @error('age') is-invalid @enderror"
                id="age"
                name="age"
                value="{{ old('age', $home->age) }}"
            >
            @error('age')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="fatherName" class="form-label">Father Name</label>
            <input
                type="text"
                class="form-control @error('fatherName') is-invalid @enderror"
                id="fatherName"
                name="fatherName"
                value="{{ old('fatherName', $home->fatherName) }}"
            >
            @error('fatherName')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="motherName" class="form-label">Mother Name</label>
            <input
                type="text"
                class="form-control"
                id="motherName"
                name="motherName"
                value="{{ old('motherName', $home->motherName) }}"
            >
        </div>

        <div class="mb-3">
            <label for="citizenshipNO" class="form-label">Citizenship No</label>
            <input
                type="text"
                class="form-control"
                id="citizenshipNO"
                name="citizenshipNO"
                value="{{ old('citizenshipNO', $home->citizenshipNO) }}"
            >
        </div>

        <div class="mb-3">
            <label for="salary" class="form-label">Salary</label>
            <input
                type="number"
                step="0.01"
                class="form-control"
                id="salary"
                name="salary"
                value="{{ old('salary', $home->salary) }}"
            >
        </div>

        <a href="{{ route('home') }}" class="btn btn-secondary">
            Cancel
        </a>

        <button type="submit" class="btn btn-warning">
            Update Student
        </button>
    </form>

</div>

</body>
</html>
