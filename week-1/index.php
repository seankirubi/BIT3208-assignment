<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>Hello World</title>
</head>

<body>

  <?php
  echo "<h1>Hello World!</h1>";
  echo "<p>PHP is working correctly on my local server.</p>";
  echo "<p>Server Software: " . $_SERVER['SERVER_SOFTWARE'] . "</p>";
  echo "<p>PHP Version: " . phpversion() . "</p>";
  ?>

</body>

</html>