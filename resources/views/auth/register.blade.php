<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<h1>Register</h1>

@if ($errors->any())
    <div style="color: red; margin-bottom: 10px;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


<form method="POST" action="{{ url('/register') }}">
    @csrf

    <h2>Student Information</h2><br><br>

    <label for="name">Full Name</label>
    <input type="text" name="name" required><br><br>

    <label for="ic_number">IC No/Identification ID</label>
    <small>*Fill in without "-" symbol</small>
    <input type="text" name="ic_number" required><br><br>

    <label for="email">Email</label>
    <input type="email" name="email" required><br><br>

    <label for="phone">Phone Number</label>
    <small>*Fill in without "-" symbol</small>
    <input type="text" name="phone" required><br><br>
        
    <label for="level">Level</label>
    <select name="level" required>
        <option value="" disabled selected>--Choose Level--</option>
        <option value="form1">Form 1</option>
        <option value="form2">Form 2</option>
        <option value="form3">Form 3</option>
        <option value="form4">Form 4</option>
        <option value="form5">Form 5</option>
    </select><br><br><br>

    <div class="gender">
        
        <input type="radio" id="male" name="gender" value="male" required>
        <label for="male">Male</label>
        
        <input type="radio" id="female" name="gender" value="female" required>
        <label for="female">Female</label>
    </div><br>

    <label for="password">Password</label>
    <input type="password" name="password" required><br><br>

    <label for="password_confirmation">Confirm Password</label>
    <input type="password" name="password_confirmation" required><br><br>

    <button type="submit">Register</button>
</form>

</body>
</html>
