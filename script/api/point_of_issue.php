<?
header('Content-Type: application/json; charset=utf-8');
require_once '../settings.php';

$mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
if($mysqli->connect_errno){
    header("Location: $site_url/500.php");
    exit;
}

$mysqli->set_charset("utf8");

$sql = "SELECT * FROM `point_of_issue` WHERE `status` = '1';";
$result = $mysqli->query($sql);
$i = 0;
while ($row = $result->fetch_assoc()){
    $i++;
    $row_this = array(
        'id' => "$row[id]",
        'address' => "$row[address]",
        'working_hours' => "$row[working_hours]",
        'phone' => "$row[phone]"
    );
    $row_this = json_encode($row_this, JSON_UNESCAPED_UNICODE);
    $array = '"'.$i.'":'.$row_this.", ".$array;
}
$array = substr($array,0,-2);
$array = "{".$array."}";
print($array);