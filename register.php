<?php
require_once 'data.php';

if (isset($_POST['submit'])) {
  $username = $_POST['username'];
  $email = $_POST['email'];
  $password = $_POST['password'];

  $hashed_password = password_hash($password, 1);

  // check if email exists 
  if (in_array(strtolower($email), $list_of_emails)) {
    echo "Email already exists";
  };

  // check if username exists 
  if (in_array($username, $list_of_usernames)) {
    echo "Username already exists";
  };

  // store the info
  $list_of_users_password[$username] = $hashed_password;
  $list_of_users_email[$username] = $email;

  if (store($list_of_users_password, $list_of_users_email)) {
    echo "Data successfully";
  } else {
    echo "Error in registration";
  };

  // $data_to_write = [];
  // $data_to_write['username_password'] = $list_of_users_password;
  // $data_to_write['username_email'] = $list_of_users_email;




  // // JSON_PRETTY_PRINT makes the file human-readable with proper formatting
  // $json_data = json_encode($data_to_write, JSON_PRETTY_PRINT);

  // if (file_put_contents('users.json', $json_data) !== false) {
  //   echo "Data successfully";
  // } else {
  //   echo "Error in registration";
  // }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Registration</title>
</head>

<body>
  <form action="" method="POST">
    <label for="username">Username</label>
    <input type="text" name="username" required="true" />
    <br />
    <br />
    <label for="email">Email</label>
    <input type="email" name="email" required="true" />
    <br />
    <br />
    <label for="password">Password</label>
    <input type="password" name="password" required="true" />
    <br />
    <br />
    <input type="hidden" name="submit">
    <button type="submit">Submit</button>
  </form>
</body>

</html>