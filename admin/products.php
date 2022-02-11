<?
require_once '../script/settings.php';
if ($_COOKIE['username'] == "" || $_COOKIE['password'] == "") {
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Responsive Admin Dashboard Template">
    <meta name="keywords" content="admin,dashboard">
    <meta name="author" content="stacks">
    <!-- The above 6 meta tags *must* come first in the head; any other head content must come *after* these tags -->

    <!-- Title -->
    <title>Товары - <? echo ($site_name); ?></title>

    <!-- Styles -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp" rel="stylesheet">
    <link href="plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="plugins/perfectscroll/perfect-scrollbar.css" rel="stylesheet">
    <link href="plugins/pace/pace.css" rel="stylesheet">
    <link href="plugins/highlight/styles/github-gist.css" rel="stylesheet">
    <link href="plugins/datatables/datatables.min.css" rel="stylesheet">


    <!-- Theme Styles -->
    <link href="css/main.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">

    <link rel="icon" type="image/png" sizes="32x32" href="images/neptune.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="images/neptune.png" />

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
        <![endif]-->
</head>

<body>
    <div class="app align-content-stretch d-flex flex-wrap">
        <? require_once 'modules/header.php'; ?>
        <div class="app-content">
            <div class="content-wrapper">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col">
                            <div class="page-description">
                                <h1>Товары</h1>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="card">
                                <div class="card-body">
                                    <table id="datatable1" class="display" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Идентификатор</th>
                                                <th>Артикул</th>
                                                <th>Статус</th>
                                                <th>Наименование</th>
                                                <th>Категория</th>
                                                <th>Поставщик</th>
                                                <th>Цена</th>
                                                <th>Скидка</th>
                                                <th>Действия</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?
                                            $url = $site_url . "/script/api/list_product.php?list=all";
                                            $url = file_get_contents($url);

                                            $category_list = json_decode($url, true);
                                            for ($i = 1; $i <= count($category_list); $i++) {
                                                if($category_list[$i]['status'] == 1){
                                                    $category_list[$i]['status'] = "Доступен";
                                                }else{
                                                    $category_list[$i]['status'] = "Недоступен";
                                                }
                                                echo ('
                                                    <tr>
                                                        <td>'.$category_list[$i]['id'].'</td>
                                                        <td>'.$category_list[$i]['article'].'</td>
                                                        <td>'.$category_list[$i]['status'].'</td>
                                                        <td>'.$category_list[$i]['name'].'</td>
                                                        <td><a href="product_category_edit.php?id='.$category_list[$i]['category']['id'].'">'.$category_list[$i]['category']['name'].'</td>
                                                        <td>'.$category_list[$i]['provider']['name'].'</td>
                                                        <td>'.$category_list[$i]['price'].' ₽</td>
                                                        <td>-'.$category_list[$i]['sale'].'%</td>
                                                        <td><a href="product_edit.php?id='.$category_list[$i]['id'].'">Перейти</a></td>
                                                    </tr>
										        ');
                                            }
                                            ?>

                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>Идентификатор</th>
                                                <th>Артикул</th>
                                                <th>Статус</th>
                                                <th>Наименование</th>
                                                <th>Категория</th>
                                                <th>Поставщик</th>
                                                <th>Цена</th>
                                                <th>Скидка</th>
                                                <th>Действия</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Javascripts -->
    <script src="plugins/jquery/jquery-3.5.1.min.js"></script>
    <script src="plugins/bootstrap/js/popper.min.js"></script>
    <script src="plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="plugins/perfectscroll/perfect-scrollbar.min.js"></script>
    <script src="plugins/pace/pace.min.js"></script>
    <script src="plugins/highlight/highlight.pack.js"></script>
    <script src="plugins/datatables/datatables.min.js"></script>
    <script src="js/main.min.js"></script>
    <script src="js/custom.js"></script>
    <script src="js/pages/datatables.js"></script>
</body>

</html>