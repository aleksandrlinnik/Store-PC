<?
header('Content-Type: application/json; charset=utf-8');
require_once '../settings.php';

if($_GET['id'] == ""){
    $id = 0;
}else{
    $id = $_GET['id'];
}

$mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
if ($mysqli->connect_errno) {
    print(json_encode(array('error' => "server error (1)"), JSON_UNESCAPED_UNICODE));
    exit;
}

$mysqli->set_charset("utf8");

$sql = "SELECT `product_comments`.`user_id`, `product_comments`.`datetime_add`, `product_comments`.`comment`, `user`.`name`, `user`.`surname` FROM `product_comments` LEFT JOIN `user`
ON `product_comments`.`user_id` = `user`.`id`
WHERE `product_comments`.`status` = '1' AND `product_comments`.`product_id` = $id ORDER BY `product_comments`.`datetime_add` DESC;";
$result = $mysqli->query($sql);
$i = 0;
while ($row = $result->fetch_assoc()){
    $i++;
    $row_this = array(
        'user_id' => "$row[user_id]",
        'user_name' => "$row[name]",
        'user_surname' => "$row[surname]",
        'datetime' => "$row[datetime_add]",
        'comment' => "$row[comment]"
    );
    $row_this = json_encode($row_this, JSON_UNESCAPED_UNICODE);
    $array = '"'.$i.'":'.$row_this.", ".$array;
}
$array = substr($array,0,-2);
$array = "{".$array."}";
print($array);
