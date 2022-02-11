<?
header('Content-Type: application/json; charset=utf-8');
require_once '../settings.php';

if($_GET['list'] == 'all'){
    $sql = "SELECT * FROM `product_category` ORDER BY `name`;";
}else{
    $sql = "SELECT * FROM `product_category` WHERE `status` = '1' ORDER BY `name`;";
}

$mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
if($mysqli->connect_errno){
    print(json_encode(array('error' => "server error (1)"), JSON_UNESCAPED_UNICODE));
    exit;
}

$mysqli->set_charset("utf8");


$result = $mysqli->query($sql);
$i = 0;
while ($row = $result->fetch_assoc()){
    $i++;
    $row_this = array(
        'id' => "$row[id]",
        'status' => "$row[status]",
        'name' => "$row[name]"
    );
    $row_this = json_encode($row_this, JSON_UNESCAPED_UNICODE);
    $array = '"'.$i.'":'.$row_this.", ".$array;
}
$array = substr($array,0,-2);
$array = "{".$array."}";
print($array);