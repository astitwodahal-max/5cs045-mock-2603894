<?php 
require "connect.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $exam_movies= $_POST['exam_movies'];
    echo htmlspecialchars($exam_movies);


}
?>
<!DOCTYPE html>

<html>
<head>
  <title>mock exam</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>MOVIES </h1>

<form>
  <label for="movieID">MovieID:</label><br>
  <input type="text" id="movieID" name="movieID"><br><br>
  <label for="title">title:</label><br>
  <input type="text" id="title" name="title"><br><br>
  
  <label for="Rating">Rating:</label><br>

<select name="Rating" id="Rating">
  <option value="1">1</option>
  <option value="2">2</option>
  <option value="3">3</option>
  <option value="4">4</option>
  <option value="5">5</option>

  <br><br>
</select>
<br><br>
<input type="Submit" id="submit" name="submit" value="submit"><br><br>








  


</form>

</body>
</html>