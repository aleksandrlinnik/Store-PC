<?
header('Content-Type: application/json; charset=utf-8');
require_once '../settings.php';

if ($_GET['username'] == "" || $_GET['password'] == "") {
    print(json_encode(array('error' => "incorrect data"), JSON_UNESCAPED_UNICODE));
    exit;
}

$mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
if ($mysqli->connect_errno) {
    print(json_encode(array('error' => "server error (1)"), JSON_UNESCAPED_UNICODE));
    exit;
}

$mysqli->set_charset("utf8");

$sql = "SELECT `id` FROM `user` WHERE `status` = '1' AND `username` = '$_GET[username]' AND `password` = '$_GET[password]';";
if (!$result = $mysqli->query($sql)) {
    print(json_encode(array('error' => "server error (2)"), JSON_UNESCAPED_UNICODE));
    exit;
}
if ($result->num_rows === 0) {
    print(json_encode(array('error' => "user no found"), JSON_UNESCAPED_UNICODE));
    exit;
}
$row = $result->fetch_assoc();

print(json_encode(array('status' => "good", 'user_id' => "$row[id]"), JSON_UNESCAPED_UNICODE));
exit;