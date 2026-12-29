<!DOCTYPE html>
<html lang="en">
<head>
    <title>Show Employees</title>
</head>
<body>
    <h1>Show Employees</h1>
    @foreach ($employees as $employee)
    <ul>
        <li>{{ $employee->name }}</li>
        <li>{{ $employee->email }}</li>
        <li>{{ $employee->phone }}</li>
    </ul>
    @endforeach
</body>
</html>