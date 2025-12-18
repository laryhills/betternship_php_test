<?php

session_start();
$file_path = 'users.json';


$json_string = file_get_contents($file_path);
if ($json_string === false) {
  die('Error reading the JSON file');
}

$data_array = json_decode($json_string, true);



$list_of_usernames = array_keys($data_array['username_email']);
$list_of_emails = array_values($data_array['username_email']);
$list_of_users_password = $data_array['username_password'];
$list_of_users_email = $data_array['username_email'];

function store($list_of_users_password, $list_of_users_email)
{
  global $file_path;

  $data_to_write = [];
  $data_to_write['username_password'] = $list_of_users_password;
  $data_to_write['username_email'] = $list_of_users_email;


  // JSON_PRETTY_PRINT makes the file human-readable with proper formatting
  $json_data = json_encode($data_to_write, JSON_PRETTY_PRINT);

  if (file_put_contents($file_path, $json_data) !== false) {
    return true;
  } else {
    echo "Error writing to the file";
    return false;
  }
}
