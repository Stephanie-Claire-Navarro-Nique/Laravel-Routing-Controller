<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Student List</h1>
    <p>This is the student view page.</p>
    <hr>
    <form action="/student/update" method="POST">
        @csrf
        @method('PUT')

        <input type="text" name="name" placeholder="Enter Name">
        <button type="submit">Update</button>
    </form>
</body>
</html>