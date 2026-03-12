<?php
$username = trim(filter_var($_POST["username"], FILTER_SANITIZE_SPECIAL_CHARS));
$email = trim(filter_var($_POST["email"], FILTER_SANITIZE_EMAIL));
$login = trim(filter_var($_POST["login"], FILTER_SANITIZE_SPECIAL_CHARS));
$pass = trim(filter_var($_POST["password"], FILTER_SANITIZE_SPECIAL_CHARS));


$error = '';
if (strlen($username) < 2)
    $error = 'Enter name';
else if (strlen($email) < 5)
    $error = 'Enter email';
else if (strlen($login) < 3)
    $error = 'Enter login';
else if (strlen($pass) < 5)
    $error = 'Enter password';

if ($error != '') {
    echo $error;
    exit();
}

require_once "../lib/mysql.php";

//$salt = 'qqesftrtfv.43sk3s0c/#$>lrl;llf';
//$pass = md5($salt . $pass);
$pass =password_hash($pass, PASSWORD_DEFAULT);

$sql = 'INSERT INTO users (name, email, login, password) VALUES(?, ?, ?, ?)';
$query = $pdo->prepare($sql);
$query->execute([$username, $email, $login, $pass]);

echo "Done";





