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

$sql = "SELECT `product`.`id`,`product`.`article`,`product`.`status`,`product`.`description`,`product`.`name`, `product_category`.`id` AS `category_id`, `product_category`.`name` AS `category_name`, `provider`.`id` AS `provider_id`, `provider`.`name` AS `provider_name`, `product`.`price`, `product`.`sale`, `product`.`image_promo` FROM `product` LEFT JOIN `product_category`
ON `product`.`category` = `product_category`.`id`LEFT JOIN `provider`
ON `product`.`provider` = `provider`.`id` WHERE `product_category`.`status` = '1' AND `provider`.`status` = '1' AND `product`.`id` = $id;";
$result = $mysqli->query($sql);
$i = 0;
$row = $result->fetch_assoc();
$row_this = array(
    'id' => "$row[id]",
    'article_number' => "$row[article]",
    'status' => "$row[status]",
    'name' => "$row[name]",
    'category' => array(
        "id" => "$row[category_id]",
        "name" => "$row[category_name]"
    ),
    'provider' => array(
        "id" => "$row[provider_id]",
        "name" => "$row[provider_name]"
    ),
    'price' => "$row[price]",
    'sale' => "$row[sale]",
    'image_promo' => $row['image_promo'],
    'description' => $row['description']
);
$row_this = json_encode($row_this, JSON_UNESCAPED_UNICODE);

print($row_this);
