<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Add Student</title></head>
<body>
  <h2>Add Student</h2>
  <form method="POST" action="index.php?action=store">
    <label>Name: <input type="text" name="name" required></label><br><br>
    <label>Email: <input type="email" name="email" required></label><br><br>
    <label>Course: <input type="text" name="course" required></label><br><br>
    <button type="submit">Save</button>
  </form>
  <p><a href="index.php">Back to List</a></p>
</body>
</html>