<?
	require_once 'script/settings.php';
	if($_COOKIE['username'] == "" || $_COOKIE['password'] == ""){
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
	<!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

	<title>Корзина - <? echo ($site_name); ?></title>

	<!-- Google font -->
	<link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700" rel="stylesheet">

	<!-- Bootstrap -->
	<link type="text/css" rel="stylesheet" href="css/bootstrap.min.css" />

	<!-- Slick -->
	<link type="text/css" rel="stylesheet" href="css/slick.css" />
	<link type="text/css" rel="stylesheet" href="css/slick-theme.css" />

	<!-- nouislider -->
	<link type="text/css" rel="stylesheet" href="css/nouislider.min.css" />

	<!-- Font Awesome Icon -->
	<link rel="stylesheet" href="css/font-awesome.min.css">

	<!-- Custom stlylesheet -->
	<link type="text/css" rel="stylesheet" href="css/style.css" />

	<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
	<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
	<!--[if lt IE 9]>
 		  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
 		  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
 		<![endif]-->

</head>

<body>
	<? require_once 'modules/header.php'; ?>

	<!-- BREADCRUMB -->
	<div id="breadcrumb" class="section">
		<!-- container -->
		<div class="container">
			<!-- row -->
			<div class="row">
				<div class="col-md-12">
					<h3 class="breadcrumb-header">Корзина</h3>
					<ul class="breadcrumb-tree">
						<li><a href="/">Главная</a></li>
						<li class="active">Корзина</li>
					</ul>
				</div>
			</div>
			<!-- /row -->
		</div>
		<!-- /container -->
	</div>
	<!-- /BREADCRUMB -->

	<!-- SECTION -->
	<div class="section">
		<!-- container -->
		<div class="container">
			<div class="table-responsive">
				<table class="table table-striped table-hover align-middle">
					<thead>
						<tr>
							<th scope="col">№ п/п</th>
							<th scope="col">Изображение</th>
							<th scope="col">Название</th>
							<th scope="col">Стоимость</th>
							<th scope="col">Действия</th>
						</tr>
					</thead>
					<tbody>
						<?
						$url = $site_url . "script/api/list_cart.php?username=$_COOKIE[username]&password=$_COOKIE[password]";
						$url = file_get_contents($url);

						$list_cart = json_decode($url, true);
						$price = 0;
						for ($i = 1; $i <= count($list_cart); $i++) {
							$price = $price + $list_cart[$i]['price'];
							echo ('
								<tr>
									<th scope="col">' . $i . '</th>
									<th scope="col"><img style="width: 120px;" src="'.$list_cart[$i]['image_promo'].'" alt="'.$list_cart[$i]['name'].'"></th>
									<th scope="col"><a href="product.php?id='.$list_cart[$i]['id'].'">'.$list_cart[$i]['name'].'</a></th>
									<th scope="col">'.$list_cart[$i]['price'].'₽</th>
									<th scope="col"><a class="btn btn-danger" href="product.php?id='.$list_cart[$i]['id'].'" role="button"><i class="fa fa-eye"></i></a>   <button onClick="delCart('.$list_cart[$i]['id'].');" class="btn btn-danger" role="button"><i class="fa fa-close"></i></button></th>
								</tr>
							');
						}
						?>

					</tbody>
					<tfoot>
						<tr>
							<th scope="col" colspan="3">Итог:</th>
							<th scope="col"><? echo($price); ?>₽</th>
							<th scope="col"></th>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
		<!-- /container -->
	</div>
	<!-- /SECTION -->

	<? require_once 'modules/footer.php'; ?>

	<!-- jQuery Plugins -->
	<script src="js/jquery.min.js"></script>
	<script src="js/bootstrap.min.js"></script>
	<script src="js/slick.min.js"></script>
	<script src="js/nouislider.min.js"></script>
	<script src="js/jquery.zoom.min.js"></script>
	<script src="js/main.js"></script>

</body>

</html>