<?php
$login = trim(filter_var($_POST["login"], FILTER_SANITIZE_SPECIAL_CHARS));
$pass = trim(filter_var($_POST["password"], FILTER_SANITIZE_SPECIAL_CHARS));

$error = '';
if (strlen($login) < 3)
    $error = 'Enter login';
else if (strlen($pass) < 5)
    $error = 'Enter password';

if ($error != '') {
    echo $error;
    exit();
}

require_once "../lib/mysql.php";

//$salt = 'qwerty*)#43sk3s0c/#$>lf';
//$pass = md5($pass);
//$pass = password_hash($pass, PASSWORD_DEFAULT);

$sql = 'SELECT id, password FROM users WHERE login = ?';
$query = $pdo->prepare($sql);
$query->execute([$login]);

$user = $query->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    echo "Such user does exits";
    exit();
}
if (!password_verify($pass, $user['password'])) {
    echo "Wrong password";
    exit();
}
setcookie('login', $login, time() + 3600 * 24 * 30, "/");
echo "Done";