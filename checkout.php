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

	<title>Оформить заказ - <? echo ($site_name); ?></title>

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
					<h3 class="breadcrumb-header">Оформить заказ</h3>
					<ul class="breadcrumb-tree">
						<li><a href="/">Главная</a></li>
						<li><a href="cart.php">Корзина</a></li>
						<li class="active">Оформить заказ</li>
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
			<!-- row -->
			<div class="row">

				<div class="col-md-7">
					<!-- Billing Details -->
					<div class="billing-details">
						<div class="section-title">
							<h3 class="title">Данные пользователя</h3>
						</div>
						<div class="form-group">
							<input class="input" type="text" name="first-name" placeholder="Введите имя" value="<? echo ($user_info['user_name']); ?>" readonly>
						</div>
						<div class="form-group">
							<input class="input" type="text" name="last-name" placeholder="Введите фамилию" value="<? echo ($user_info['user_surname']); ?>" readonly>
						</div>
						<div class="form-group">
							<input class="input" type="email" name="email" placeholder="Введите адрес электронной почты" value="<? echo ($user_info['user_email']); ?>" readonly>
						</div>
					</div>
					<!-- /Billing Details -->
				</div>

				<!-- Order Details -->
				<div class="col-md-5 order-details">
					<div class="section-title text-center">
						<h3 class="title">Ваш заказ</h3>
					</div>
					<div class="order-summary">
						<div class="order-col">
							<div><strong>ТОВАР</strong></div>
							<div><strong>СТОИМОСТЬ</strong></div>
						</div>
						<div class="order-products">
							<?
							$url = $site_url . "script/api/list_cart.php?username=$_COOKIE[username]&password=$_COOKIE[password]";
							$url = file_get_contents($url);

							$list_cart = json_decode($url, true);
							$price = 0;
							for ($i = 1; $i <= count($list_cart); $i++) {
								$price = $price + $list_cart[$i]['price'];
								echo ('
									<div class="order-col">
										<div>' . $list_cart[$i]['name'] . '</div>
										<div>' . $list_cart[$i]['price'] . '₽</div>
									</div>
								');
							}
							?>


						</div>
						<div class="order-col">
							<div><strong>ИТОГ</strong></div>
							<div><strong class="order-total"><? echo ($price); ?>₽</strong></div>
						</div>
					</div>
					<div class="point_of_issue">
						<h4>Доставка</h4>
						<div class="input-radio">
							<input type="radio" name="payment" id="payment-1">
							<label for="payment-1">
								<span></span>
								Самовывоз
							</label>
							<div class="caption" style="box-sizing: border-box;padding-left: 30px;">
								<?
									$url = $site_url."script/api/point_of_issue.php";
									$url = file_get_contents($url);
									
									$point_of_issue = json_decode($url, true);
									for($i = 1; $i <= count($point_of_issue); $i++){
										echo('
										<div class="input-radio">
											<input type="radio" name="point_of_issue" id="point_of_issue-'.$point_of_issue[$i]['id'].'">
											<label for="point_of_issue-'.$point_of_issue[$i]['id'].'">
												<span></span>
												'.$point_of_issue[$i]['address'].'
											</label>
											<div class="caption">
												<p>Телефон: '.$point_of_issue[$i]['phone'].'<br>Часы работы: '.$point_of_issue[$i]['working_hours'].'</p>
											</div>
										</div>
										');
									}
								?>
							</div>
						</div>
						<div class="input-radio">
							<input type="radio" name="payment" id="payment-2">
							<label for="payment-2">
								<span></span>
								Курьерская доставка
							</label>
							<div class="caption">
								<p>В течении нескольких минут с Вами свяжется наш представитель.</p>
							</div>
						</div>
					</div>
					<div class="payment-method">
						<h4>Способ оплаты</h4>
						<div class="input-radio">
							<input type="radio" name="payment_method" id="payment_method-1">
							<label for="payment_method-1">
								<span></span>
								Наличный расчёт
							</label>
							<div class="caption">
								<p>Расчет в точке вручения товара.</p>
							</div>
						</div>
						<div class="input-radio">
							<input type="radio" name="payment_method" id="payment_method-2">
							<label for="payment_method-2">
								<span></span>
								Банковская карта
							</label>
							<div class="caption">
								<p>Оплата картой через сайт.</p>
							</div>
						</div>
						<div class="input-radio">
							<input type="radio" name="payment_method" id="payment_method-3">
							<label for="payment_method-3">
								<span></span>
								Денежный перевод
							</label>
							<div class="caption">
								<p>Оплата при помощи денежного перевода в банке.</p>
							</div>
						</div>
					</div>
					<a href="#" class="primary-btn order-submit">Оформить заказ</a>
				</div>
				<!-- /Order Details -->
			</div>
			<!-- /row -->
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