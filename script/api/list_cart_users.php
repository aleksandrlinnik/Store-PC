<?
header('Content-Type: application/json; charset=utf-8');
require_once '../settings.php';

$mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
if($mysqli->connect_errno){
    print(json_encode(array('error' => "server error (1)"), JSON_UNESCAPED_UNICODE));
    exit;
}

$mysqli->set_charset("utf8");

$sql = "SELECT `cart`.`id`, `cart`.`date_add`, `product`.`name` AS `product_name`, `product`.`id` AS `product_id`, `user`.`id`  AS `user_id`, `user`.`name`  AS `user_name`, `user`.`surname` AS `user_surname` FROM `cart` LEFT JOIN `user`
ON `cart`.`user_id` = `user`.`id`LEFT JOIN `product`
ON `product`.`id` = `cart`.`product_id` WHERE `cart`.`status` = '1';";
$result = $mysqli->query($sql);
$i = 0;
while ($row = $result->fetch_assoc()){
    $i++;
    $row_this = array(
        'id' => "$row[id]",
        'date_add' => "$row[date_add]",
        'product_name' => "$row[product_name]",
        'product_id' => "$row[product_id]",
        'user_id' => "$row[user_id]",
        'user_name' => "$row[user_name] $row[user_surname]",
    );
    $row_this = json_encode($row_this, JSON_UNESCAPED_UNICODE);
    $array = '"'.$i.'":'.$row_this.", ".$array;
}
$array = substr($array,0,-2);
$array = "{".$array."}";
print($array);