<!DOCTYPE html>
<html>
<head>
    <title>Student List</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<div class="container">

<h1>Student List</h1>

<nav>
    <a href="/">Home</a>
    <a href="/about">About</a>
    <a href="/contact">Contact</a>
    <a href="/students">Student List</a>
</nav>

<ul>
    @foreach($students as $student)
        <li>{{ $student }}</li>
    @endforeach
</ul>

</div>

</body>
</html>