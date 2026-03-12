<?php
$username = trim(filter_var($_POST["name"], FILTER_SANITIZE_SPECIAL_CHARS));
$email = trim(filter_var($_POST["email"], FILTER_SANITIZE_EMAIL));
$mess = trim(filter_var($_POST["mess"], FILTER_SANITIZE_SPECIAL_CHARS));

$error = '';
if (strlen($username) < 2)
    $error = 'Enter name';
else if (strlen($email) < 5)
    $error = 'Enter email';
else if (strlen($mess) < 10)
    $error = 'Enter message';

if ($error != '') {
    echo $error;
    exit();
}

$to = "romamalarenko1@gmail.com";
$subject = "=?utf-8?B?" . base64_encode("New message") . "?=";
$message = "User: $username.<br>$mess";
$headers = "From: $email\r\nReply-to: $email\r\nContent-type: text/plain; charset=utf-8\r\n";

mail($to, $subject, $mess, $headers);

echo "Done";





