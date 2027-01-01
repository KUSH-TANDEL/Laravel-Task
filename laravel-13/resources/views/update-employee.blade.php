<!DOCTYPE html>
<html lang="en">
<head>
   <title>Update Employee</title>
</head>
<body>
   <h1>Update Employee</h1>
   <form action="/update-employee/{{$emp->id}}" method="post">
      @csrf
      <input type="text" name="name" value="{{$emp->name}}" placeholder="enter your name"> <br/><br />
      <input type="text" name="email" value="{{$emp->email}}" placeholder="enter your email"> <br/><br />
      <input type="text" name="phone" value="{{$emp->phone}}" placeholder="enter your phone"> <br/><br />
      <button>Update employee</button>
   </form>
</body>
</html>
