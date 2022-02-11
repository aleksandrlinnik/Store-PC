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

$sql = "SELECT `product_comments`.`id`, `product_comments`.`status`, `user`.`name`, `user`.`surname`, `user`.`id` AS `user_id`, `product`.`name` AS `product_name`, `product`.`id` AS `product_id`, `product_comments`.`datetime_add`, `product_comments`.`comment` FROM `product_comments` LEFT JOIN `user`
ON `product_comments`.`user_id` = `user`.`id` LEFT JOIN `product`
ON `product_comments`.`product_id` = `product`.`id` ORDER BY `product_comments`.`datetime_add` DESC;";
$result = $mysqli->query($sql);
$i = 0;
while ($row = $result->fetch_assoc()){
    $i++;
    $row_this = array(
        'id' => "$row[id]",
        'status' => "$row[status]",
        'user_id' => "$row[user_id]",
        'user_name' => "$row[name] $row[surname]",
        'product_id' => "$row[product_id]",
        'product_name' => "$row[product_name]",
        'datetime_add' => "$row[datetime_add]",
        'comment' => "$row[comment]"
    );
    $row_this = json_encode($row_this, JSON_UNESCAPED_UNICODE);
    $array = '"'.$i.'":'.$row_this.", ".$array;
}
$array = substr($array,0,-2);
$array = "{".$array."}";
print($array);
