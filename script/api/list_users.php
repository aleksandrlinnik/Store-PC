<?
header('Content-Type: application/json; charset=utf-8');
require_once '../settings.php';

$mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
if($mysqli->connect_errno){
    print(json_encode(array('error' => "server error (1)"), JSON_UNESCAPED_UNICODE));
    exit;
}

$mysqli->set_charset("utf8");

$sql = "SELECT `user`.`id`,`user`.`status`,`user`.`name`, `user`.`surname`, `user`.`email`, `user`.`birthday`, `user`.`username`, `user_category`.`name` AS `user_category_name` FROM `user` LEFT JOIN `user_category`
ON `user_category`.`id` = `user`.`category`;";
$result = $mysqli->query($sql);
$i = 0;
while ($row = $result->fetch_assoc()){
    $i++;
    $row_this = array(
        'id' => "$row[id]",
        'status' => "$row[status]",
        'user_category' => "$row[user_category_name]",
        'username' => "$row[username]",
        'name' => "$row[name]",
        'surname' => "$row[surname]",
        'email' => "$row[email]",
        'birthday' => "$row[birthday]"
    );
    $row_this = json_encode($row_this, JSON_UNESCAPED_UNICODE);
    $array = '"'.$i.'":'.$row_this.", ".$array;
}
$array = substr($array,0,-2);
$array = "{".$array."}";
print($array);