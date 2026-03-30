<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <table border="1">
    <thead>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Course</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($user as $us) 
        <tr>
            <td>{{ $us->name }}</td>
            <td>{{ $us->email }}</td>
            <td>{{ $us->created_at }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
</body>
</html>