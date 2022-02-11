<?
require_once 'script/settings.php';
?>
<!DOCTYPE html>
<html lang="ru">

<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

	<title>Адреса выдачи - <? echo ($site_name); ?></title>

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
		.input-radio,
		.input-checkbox {
			position: relative;
			display: block;
			background: #fbfbfc;
			margin: 15px 0;
			box-sizing: border-box;
			padding: 15px;
			border-radius: 5px;
		}

		.input-radio label,
		.input-checkbox label {
			font-weight: bold;
			min-height: 20px;
			padding-left: 0;
			margin-bottom: 5px;
			cursor: pointer;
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
					<h3 class="breadcrumb-header">Адреса выдачи</h3>
					<ul class="breadcrumb-tree">
						<li><a href="/">Главная страница</a></li>
						<li class="active">Адреса выдачи</li>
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
			<?
			$url = $site_url . "script/api/point_of_issue.php";
			$url = file_get_contents($url);

			$point_of_issue = json_decode($url, true);
			for ($i = 1; $i <= count($point_of_issue); $i++) {
				echo ('
					<div class="input-radio">
						<input type="radio" name="point_of_issue" id="point_of_issue-' . $point_of_issue[$i]['id'] . '">
						<label for="point_of_issue-' . $point_of_issue[$i]['id'] . '">
							' . $point_of_issue[$i]['address'] . '
						</label>
						<div class="caption">
							<p>Телефон: ' . $point_of_issue[$i]['phone'] . '<br>Часы работы: ' . $point_of_issue[$i]['working_hours'] . '</p>
						</div>
					</div>
					');
			}
			?>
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