<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Average Result</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css">
</head>
<body class="p-4">
<div class="container">
    <h1>Average Grade</h1>
    <p><strong>Student:</strong> {{ $student->name }}</p>
    <p><strong>Grades:</strong> {{ implode(', ', $student->getGrades()) }}</p>
    <p><strong>Average:</strong> {{ number_format($average, 2) }}</p>

    <a href="{{ route('students.create') }}" class="btn btn-secondary">Enter Another</a>
</div>
</body>
</html>