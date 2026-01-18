<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Edit Student</title></head>
<body>
  <h2>Edit Student</h2>
  <form method="POST" action="index.php?action=update">
    <input type="hidden" name="id" value="<?= htmlspecialchars($student['id']) ?>">
    <label>Name: <input type="text" name="name" value="<?= htmlspecialchars($student['name']) ?>" required></label><br><br>
    <label>Email: <input type="email" name="email" value="<?= htmlspecialchars($student['email']) ?>" required></label><br><br>
    <label>Course: <input type="text" name="course" value="<?= htmlspecialchars($student['course']) ?>" required></label><br><br>
    <button type="submit">Update</button>
  </form>
  <p><a href="index.php">Back to List</a></p>
</body>
</html>