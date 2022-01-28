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

$sql = "SELECT `evaluation` FROM `product_evaluation`
WHERE `product_evaluation`.`product_id` = $id;";
$result = $mysqli->query($sql);
$p1 = 0;
$p2 = 0;
$p3 = 0;
$p4 = 0;
$p5 = 0;
$summ = 0;
$k = 0;
while ($row = $result->fetch_assoc()){
    $k++;
    $summ = $summ + $row['evaluation'];
    if($row['evaluation'] == 1){
        $p1++;
    }
    if($row['evaluation'] == 2){
        $p2++;
    }
    if($row['evaluation'] == 3){
        $p3++;
    }
    if($row['evaluation'] == 4){
        $p4++;
    }
    if($row['evaluation'] == 5){
        $p5++;
    }
}
$Average_rating = round( ($summ / $k) , 2);
$row_this = array(
    'Evaluation_1' => "$p1",
    'Evaluation_2' => "$p2",
    'Evaluation_3' => "$p3",
    'Evaluation_4' => "$p4",
    'Evaluation_5' => "$p5",
    'Average_rating' => "$Average_rating",
    'Summ_rating' => "$summ"
);
$row_this = json_encode($row_this, JSON_UNESCAPED_UNICODE);
print($row_this);
