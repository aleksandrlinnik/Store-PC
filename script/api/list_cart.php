<?
header('Content-Type: application/json; charset=utf-8');
require_once '../settings.php';

if ($_GET['username'] == "" || $_GET['password'] == "") {
    print(json_encode(array('error' => "incorrect data"), JSON_UNESCAPED_UNICODE));
    exit;
}

$mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
if($mysqli->connect_errno){
    print(json_encode(array('error' => "server error (1)"), JSON_UNESCAPED_UNICODE));
    exit;
}

$mysqli->set_charset("utf8");

$sql = "SELECT `product`.`id`,`product`.`name`, `product`.`price`, `product`.`sale`, `product`.`image_promo` FROM `product` LEFT JOIN `cart`
ON `product`.`id` = `cart`.`product_id`LEFT JOIN `user`
ON `cart`.`user_id` = `user`.`id` WHERE `user`.`status` = '1' AND `product`.`status` = '1' AND `user`.`username` = '$_GET[username]' AND `user`.`password` = '$_GET[password]';";
$result = $mysqli->query($sql);
$i = 0;
while ($row = $result->fetch_assoc()){
    $i++;
    $row_this = array(
        'id' => "$row[id]",
        'name' => "$row[name]",
        'price' => $row['price'] * ((100 - $row['sale']) / 100),
        'image_promo' => $row['image_promo']
    );
    $row_this = json_encode($row_this, JSON_UNESCAPED_UNICODE);
    $array = '"'.$i.'":'.$row_this.", ".$array;
}
$array = substr($array,0,-2);
$array = "{".$array."}";
print($array);