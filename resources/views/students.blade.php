<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registered Students - RP Tumba College</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f5fa; margin: 0; padding: 0; }
        .content { padding: 40px 16px; }
        .card { max-width: 900px; margin: auto; background: #fff; padding: 28px; border-radius: 10px;
                box-shadow: 0 2px 10px rgba(0,0,0,.1); }
        h2 { margin-top: 0; color: #1b3a6b; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { padding: 10px 12px; border: 1px solid #ddd; text-align: left; font-size: 14px; }
        th { background: #1b3a6b; color: #fff; }
        tr:nth-child(even) { background: #f7f9fc; }
        .success { background: #e6f6ec; color: #1e7b45; padding: 10px 14px; border-radius: 6px; margin-bottom: 10px; }
        .btn { display: inline-block; padding: 10px 16px; background: #1b3a6b; color: #fff;
               text-decoration: none; border-radius: 6px; font-size: 14px; }
        .empty { text-align: center; color: #777; }
    </style>
</head>
<body>
@include('partials.header')
<div class="content">
<div class="card">
    <h2>Registered Students</h2>

    @if (session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <a class="btn" href="/students/create">+ Register new student</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Student name</th>
                <th>Registration number</th>
                <th>Email</th>
                <th>Gender</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($students as $student)
                <tr>
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->student_name }}</td>
                    <td>{{ $student->registration_number }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->gender }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="empty">No students registered yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>
</body>
</html>
