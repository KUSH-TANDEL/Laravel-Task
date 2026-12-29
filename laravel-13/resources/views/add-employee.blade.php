<!DOCTYPE html>
<html lang="en">
<head>
   <title>add employee</title>
</head>
<body>
   <h1>Add Employee</h1>
   <form action="/add-employee" method="post">
      @csrf
      <input type="text" name="name" placeholder="enter your name"> <br/><br />
      <input type="text" name="email" placeholder="enter your email"> <br/><br />
      <input type="text" name="phone" placeholder="enter your phone"> <br/><br />
      <button>Add new employee</button>
   </form>
</body>
</html>
