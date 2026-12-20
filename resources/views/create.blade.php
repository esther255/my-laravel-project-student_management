<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Student - RP Tumba College</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f5fa; margin: 0; padding: 0; }
        .content { padding: 40px 16px; }
        .card { max-width: 460px; margin: auto; background: #fff; padding: 28px; border-radius: 10px;
                box-shadow: 0 2px 10px rgba(0,0,0,.1); }
        h2 { margin-top: 0; color: #1b3a6b; }
        label { display: block; margin: 14px 0 6px; font-weight: bold; font-size: 14px; }
        input, select { width: 100%; padding: 10px; border: 1px solid #bbb; border-radius: 6px; box-sizing: border-box; }
        button { margin-top: 20px; width: 100%; padding: 11px; background: #1b3a6b; color: #fff;
                 border: 0; border-radius: 6px; font-size: 15px; cursor: pointer; }
        button:hover { background: #142b50; }
        .error { color: #c0392b; font-size: 13px; margin-top: 4px; }
        a { display: inline-block; margin-top: 14px; color: #1b3a6b; font-size: 14px; }
    </style>
</head>
<body>
@include('partials.header')
<div class="content">
<div class="card">
    <h2>Student Registration</h2>

    <form action="/students/store" method="POST">
        @csrf

        <label for="student_name">Student name</label>
        <input type="text" id="student_name" name="student_name" value="{{ old('student_name') }}" required>
        @error('student_name') <div class="error">{{ $message }}</div> @enderror

        <label for="registration_number">Registration number</label>
        <input type="text" id="registration_number" name="registration_number" value="{{ old('registration_number') }}" required>
        @error('registration_number') <div class="error">{{ $message }}</div> @enderror

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        @error('email') <div class="error">{{ $message }}</div> @enderror

        <label for="gender">Gender</label>
        <select id="gender" name="gender" required>
            <option value="">-- Select gender --</option>
            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
        </select>
        @error('gender') <div class="error">{{ $message }}</div> @enderror

        <button type="submit">Register Student</button>
    </form>

    <a href="/students">View registered students &rarr;</a>
</div>
</div>
</body>
</html>
