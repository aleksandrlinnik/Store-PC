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

$sql = "SELECT `product_specifications`.`name`, `product_features`.`content` FROM `product_features` LEFT JOIN `product_specifications`
ON `product_features`.`specifications` = `product_specifications`.`id`
WHERE `product_specifications`.`status` = '1' AND `product_features`.`product_id` = $id;";
$result = $mysqli->query($sql);
$i = 0;
while ($row = $result->fetch_assoc()){
    $i++;
    $row_this = array(
        'name' => "$row[name]",
        'content' => "$row[content]"
    );
    $row_this = json_encode($row_this, JSON_UNESCAPED_UNICODE);
    $array = '"'.$i.'":'.$row_this.", ".$array;
}
$array = substr($array,0,-2);
$array = "{".$array."}";
print($array);
