<!DOCTYPE html>
<html>
<body>
{{$val}}
<h2>HTML Forms</h2>

<form action="" method="POST">
    @csrf
  <label for="name">Name:</label><br>
  <input type="text" id="name" name="Name"><br>
  <label for="class">Class</label><br>
  <input type="text" id="class" name="Class"><br><br>
  <label for="email">Email</label><br>
  <input type="email" id="email" name="Email"><br><br>
  <input type="submit" value="Submit">
</form> 

</body>
</html>

