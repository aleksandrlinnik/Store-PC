<?
header('Content-Type: application/json; charset=utf-8');
require_once '../settings.php';

if($_GET['category']){
    $param = "AND `product_category`.`id` = '$_GET[category]' $param";
}

if($_GET['sale'] == 'yes'){
    $param = "AND `product`.`sale` != '0' $param";
}else{
}

if($_GET['search']){
    $param = "AND `product`.`name` LIKE '%$_GET[search]%' $param";
}else{
}


if($_GET['from'] == ""){
    $from = 0;
}else{
    $from = $_GET['from'];
}

if($_GET['to'] == ""){
    $to = 10;
}else{
    $to = $_GET['to'];
}

if($_GET['list'] == 'all'){
    $sql = "SELECT `product`.`id`,`product`.`name`,`product`.`article`,`product`.`status`, `product_category`.`id` AS `category_id`, `product_category`.`name` AS `category_name`, `provider`.`id` AS `provider_id`, `provider`.`name` AS `provider_name`, `product`.`price`, `product`.`sale`, `product`.`image_promo` FROM `product` LEFT JOIN `product_category`
    ON `product`.`category` = `product_category`.`id`LEFT JOIN `provider`
    ON `product`.`provider` = `provider`.`id` LIMIT $from, $to;";
}else{
    $sql = "SELECT `product`.`id`,`product`.`name`,`product`.`article`,`product`.`status`, `product_category`.`id` AS `category_id`, `product_category`.`name` AS `category_name`, `provider`.`id` AS `provider_id`, `provider`.`name` AS `provider_name`, `product`.`price`, `product`.`sale`, `product`.`image_promo` FROM `product` LEFT JOIN `product_category`
    ON `product`.`category` = `product_category`.`id`LEFT JOIN `provider`
    ON `product`.`provider` = `provider`.`id` WHERE `product`.`status` = '1' AND `product_category`.`status` = '1' AND `provider`.`status` = '1' $param LIMIT $from, $to;";
}

$mysqli = new mysqli("$mysql_host", "$mysql_username", "$mysql_password", "$mysql_database");
if($mysqli->connect_errno){
    header("Location: $site_url/500.php");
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
        'article' => "$row[article]",
        'name' => "$row[name]",
        'category' => array(
            "id" => "$row[category_id]",
            "name"=>"$row[category_name]"
        ),
        'provider' => array(
            "id" => "$row[provider_id]",
            "name"=>"$row[provider_name]"
        ),
        'price' => "$row[price]",
        'sale' => "$row[sale]",
        'image_promo' => $row['image_promo']
    );
    $row_this = json_encode($row_this, JSON_UNESCAPED_UNICODE);
    $array = '"'.$i.'":'.$row_this.", ".$array;
}
$array = substr($array,0,-2);
$array = "{".$array."}";
print($array);