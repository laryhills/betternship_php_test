<?php

require_once 'data.php';

if (isset($_POST['submit'])) {
  $username = htmlspecialchars($_POST['username']);
  $password = htmlspecialchars($_POST['password']);


  // check if username exists 
  if (!in_array($username, $list_of_usernames)) {
    echo "wrong login!";
  } else {

    $hashed_password =   $list_of_users_password[$username];
    if (password_verify($password, $hashed_password)) {
      $_SESSION['user'] = [
        'username' => $username,
        'email' => $list_of_users_email[$username]
      ];
      header('location: index.php');
    } else {
      echo "wrong login";
    }
  }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
</head>

<body>
  <form action="" method="POST">
    <label for="username">Username</label>
    <input type="text" name="username" required="true" />
    <br />
    <br />
    <label for="password">Password</label>
    <input type="password" name="password" required="true" />
    <br />
    <br />
    <input type="hidden" name="submit">
    <button type="submit">Login</button>
  </form>
</body>

</html>