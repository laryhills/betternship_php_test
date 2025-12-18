<?php

require_once 'data.php';

if (!$_SESSION['user']) {
  header('location: login.php');
}

if (isset($_POST['logout'])) {
  unset($_SESSION['user']);
  header('location: login.php');
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
</head>

<body>
  <h1>Welcome, <?php echo $_SESSION['user']['username'] ?></h1>

  <br />
  <form action="" method="POST">

    <input type="hidden" name="logout">
    <button type="submit">Logout</button>
  </form>


</body>

</html>