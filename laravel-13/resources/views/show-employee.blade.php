<!DOCTYPE html>
<html lang="en">
<head>
    <title>Show Employees</title>
    <style>
        ul {
            width: 500px;
            list-style: none;
            display: flex;
            justify-content: space-between;
        }
        .heading{
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h1>Show Employees</h1>
    <ul class="heading" >
        <li>Name</li>
        <li>Email</li>
        <li>Phone</li>
        <li>Operations</li>
    </ul>
    @foreach ($employees as $employee)
    <ul>
        <li>{{ $employee->name }}</li>
        <li>{{ $employee->email }}</li>
        <li>{{ $employee->phone }}</li>
        <li>
            <a href="delete-employee/{{ $employee->id }}">Delete</a>
            <a href="update-employee/{{ $employee->id }}">Update</a>
        </li>
    </ul>
    @endforeach
</body>
</html>