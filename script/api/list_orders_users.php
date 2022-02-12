<?
header('Content-Type: application/json; charset=utf-8');
require_once '../settings.php';

$mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
if($mysqli->connect_errno){
    print(json_encode(array('error' => "server error (1)"), JSON_UNESCAPED_UNICODE));
    exit;
}

$mysqli->set_charset("utf8");

$sql = "SELECT `orders`.`id`, `orders`.`status`, `orders`.`datetime_add`, `orders`.`price`, `payment_method`.`name` AS `payment_method`, `method_of_obtaining`.`name`  AS `method_of_obtaining`, `point_of_issue`.`address`  AS `point_of_issue` FROM `orders` LEFT JOIN `payment_method`
ON `orders`.`payment_method` = `payment_method`.`id`LEFT JOIN `method_of_obtaining`
ON `method_of_obtaining`.`id` = `orders`.`method_of_obtaining` LEFT JOIN `point_of_issue`
ON `point_of_issue`.`id` = `orders`.`point_of_issue`;";
$result = $mysqli->query($sql);
$i = 0;
while ($row = $result->fetch_assoc()){
    $i++;
    $row_this = array(
        'id' => "$row[id]",
        'status' => "$row[status]",
        'datetime_add' => "$row[datetime_add]",
        'price' => "$row[price]",
        'payment_method' => "$row[payment_method]",
        'method_of_obtaining' => "$row[method_of_obtaining]",
        'point_of_issue' => "$row[point_of_issue]",
    );
    $row_this = json_encode($row_this, JSON_UNESCAPED_UNICODE);
    $array = '"'.$i.'":'.$row_this.", ".$array;
}
$array = substr($array,0,-2);
$array = "{".$array."}";
print($array);