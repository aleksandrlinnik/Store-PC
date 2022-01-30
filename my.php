<?
require_once 'script/settings.php';
if ($_COOKIE['username'] == "" || $_COOKIE['password'] == "") {
	header('Location: login.php');
	exit;
}

$url = $site_url . "script/api/user_login.php?username=$_COOKIE[username]&password=$_COOKIE[password]";
$url = file_get_contents($url);
$user_info = json_decode($url, true);

if ($user_info['error'] != "") {
	header("Location: login.php");
	exit();
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

	<title>Мой аккаунт - <? echo ($site_name); ?></title>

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

	<style>
		.info_name {}

		.info_cont {
			font-weight: bold;
			font-size: 24px;
			margin-bottom: 30px;
		}
	</style>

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
					<h3 class="breadcrumb-header">Мой аккаунт</h3>
					<ul class="breadcrumb-tree">
						<li><a href="/">Главная</a></li>
						<li class="active">Мой аккаунт</li>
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
			<div class="info_name">Имя пользователя:</div>
			<div class="info_cont"><? echo ($_COOKIE['username']); ?></div>
			<div class="info_name">Имя:</div>
			<div class="info_cont"><? echo ($user_info['user_name']); ?></div>
			<div class="info_name">Фамилия:</div>
			<div class="info_cont"><? echo ($user_info['user_surname']); ?></div>
			<div class="info_name">Адрес электронной почты:</div>
			<div class="info_cont"><? echo ($user_info['user_email']); ?></div>
			<div class="info_name">День рождения:</div>
			<div class="info_cont"><? echo (date_format(date_create($user_info['user_birthday']), 'd.m.Y')); ?></div>
			<div class="info_name">Уровень доступа:</div>
			<div class="info_cont"><? echo ($user_info['user_category']); ?></div>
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