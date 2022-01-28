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

		<title>Главная - <? echo($site_name); ?></title>

		<!-- Google font -->
		<link href="https://fonts.googleapis.com/css?family=Montserrat:400,500,700" rel="stylesheet">

		<!-- Bootstrap -->
		<link type="text/css" rel="stylesheet" href="css/bootstrap.min.css"/>

		<!-- Slick -->
		<link type="text/css" rel="stylesheet" href="css/slick.css"/>
		<link type="text/css" rel="stylesheet" href="css/slick-theme.css"/>

		<!-- nouislider -->
		<link type="text/css" rel="stylesheet" href="css/nouislider.min.css"/>

		<!-- Font Awesome Icon -->
		<link rel="stylesheet" href="css/font-awesome.min.css">

		<!-- Custom stlylesheet -->
		<link type="text/css" rel="stylesheet" href="css/style.css"/>

		<!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
		<!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
		<!--[if lt IE 9]>
		  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
		  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
		<![endif]-->

    </head>
	<body>
		<? require_once 'modules/header.php'; ?>

		<!-- SECTION -->
		<div class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
					<!-- shop -->
					<div class="col-md-4 col-xs-6">
						<div class="shop">
							<div class="shop-img">
								<img src="./img/shop01.png" alt="">
							</div>
							<div class="shop-body">
								<h3>Ноутбуки<br>для Вас</h3>
								<a href="store.php?category=13" class="cta-btn">Смотреть <i class="fa fa-arrow-circle-right"></i></a>
							</div>
						</div>
					</div>
					<!-- /shop -->

					<!-- shop -->
					<div class="col-md-4 col-xs-6">
						<div class="shop">
							<div class="shop-img">
								<img src="./img/shop03.png" alt="">
							</div>
							<div class="shop-body">
								<h3>Акустика<br>для дома</h3>
								<a href="store.php?category=14" class="cta-btn">Смотреть <i class="fa fa-arrow-circle-right"></i></a>
							</div>
						</div>
					</div>
					<!-- /shop -->

					<!-- shop -->
					<div class="col-md-4 col-xs-6">
						<div class="shop">
							<div class="shop-img">
								<img src="./img/shop02.png" alt="">
							</div>
							<div class="shop-body">
								<h3>Принтеры<br>и МФУ</h3>
								<a href="store.php?category=15" class="cta-btn">Смотреть <i class="fa fa-arrow-circle-right"></i></a>
							</div>
						</div>
					</div>
					<!-- /shop -->
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /SECTION -->

		<!-- HOT DEAL SECTION -->
		<div id="hot-deal" class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
					<div class="col-md-12">
						<div class="hot-deal">
							<ul class="hot-deal-countdown">
								<li>
									<div>
										<h3>02</h3>
										<span>дня</span>
									</div>
								</li>
								<li>
									<div>
										<h3>10</h3>
										<span>часов</span>
									</div>
								</li>
								<li>
									<div>
										<h3>34</h3>
										<span>минуты</span>
									</div>
								</li>
								<li>
									<div>
										<h3>40</h3>
										<span>секунд</span>
									</div>
								</li>
							</ul>
							<h2 class="text-uppercase">Очень горячая распродажа</h2>
							<p>Скидки на новую технику до 50%</p>
							<a class="primary-btn cta-btn" href="#sale_block">Подробнее</a>
						</div>
					</div>
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /HOT DEAL SECTION -->

		<!-- SECTION -->
		<div class="section" id="sale_block">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">

					<!-- section title -->
					<div class="col-md-12">
						<div class="section-title">
							<h3 class="title">🔥 Товары со скидкой 🔥</h3>
							
						</div>
					</div>
					<!-- /section title -->

					<!-- Products tab & slick -->
					<div class="col-md-12">
						<div class="row">
							<div class="products-tabs">
								<!-- tab -->
								<div id="tab1" class="tab-pane active">
									<div class="products-slick" data-nav="#slick-nav-1">
										<!-- product -->
										<?
											$url = $site_url."script/api/list_product.php?from=0&to=10&sale=yes";
											$url = file_get_contents($url);
											
											$new_products = json_decode($url, true);
											for($i = 1; $i <= count($new_products); $i++){
												echo('
													<div class="product">
														<div class="product-img" style="width: 260px;height: 260px;background-size: contain;background-position: center;background-repeat: no-repeat;background-image: url('.$new_products[$i]['image_promo'].');">
															<div class="product-label">
												');
												if($new_products[$i]['sale'] != 0){
													echo('<span class="sale">-'.$new_products[$i]['sale'].'%</span>');
												}
												echo('
															</div>
														</div>
														<div class="product-body">
															<a href="store.php?category='.$new_products[$i]['category']['id'].'" class="product-category">'.$new_products[$i]['category']['name'].'</a>
															<h3 class="product-name"><a href="product.php?id='.$new_products[$i]['id'].'">'.$new_products[$i]['name'].'</a></h3>
												');
												if($new_products[$i]['sale'] != 0){
													echo('<h4 class="product-price">'.$new_products[$i]['price'] * ((100-$new_products[$i]['sale']) / 100).'₽ <del class="product-old-price">'.$new_products[$i]['price'].'₽</del></h4>');
												}else{
													echo('<h4 class="product-price">'.$new_products[$i]['price'].'₽</h4>');
												}
												echo('
														</div>
														<div class="add-to-cart">
															<button onClick="addCart('.$new_products[$i]['id'].');" class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> В корзину</button>
														</div>
													</div>
												');
											}
										?>
										<!-- /product -->

									</div>
									<div id="slick-nav-1" class="products-slick-nav"></div>
								</div>
								<!-- /tab -->
							</div>
						</div>
					</div>
					<!-- Products tab & slick -->
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /SECTION -->

		<!-- SECTION -->
		<div class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
					<div class="col-md-4 col-xs-6">
						<div class="section-title">
							<h4 class="title">Новые процессоры</h4>
							<div class="section-nav">
								<div id="slick-nav-3" class="products-slick-nav"></div>
							</div>
						</div>

						<div class="products-widget-slick" data-nav="#slick-nav-3">
							<div>
								<!-- product widget -->
								<?
									$url = $site_url."script/api/list_product.php?category=1&from=0&to=5";
									$url = file_get_contents($url);
									
									$new_products = json_decode($url, true);
									for($i = 1; $i <= count($new_products); $i++){
										echo('
											<div class="product-widget">
												<div class="product-img">
													<img src="'.$new_products[$i]['image_promo'].'" alt="">
												</div>
												<div class="product-body">
													<a href="store.php?category='.$new_products[$i]['category']['id'].'" class="product-category">'.$new_products[$i]['category']['name'].'</a>
													<h3 class="product-name"><a href="product.php?id='.$new_products[$i]['id'].'">'.$new_products[$i]['name'].'</a></h3>
										');
										if($new_products[$i]['sale'] != 0){
											echo('<h4 class="product-price">'.$new_products[$i]['price'] * ((100-$new_products[$i]['sale']) / 100).'₽ <del class="product-old-price">'.$new_products[$i]['price'].'₽</del></h4>');
										}else{
											echo('<h4 class="product-price">'.$new_products[$i]['price'].'₽</h4>');
										}
										echo('
												</div>
											</div>
										');
									}
								?>
								
								<!-- /product widget -->
							</div>
						</div>
					</div>

					<div class="col-md-4 col-xs-6">
						<div class="section-title">
							<h4 class="title">Новые видеокарты</h4>
							<div class="section-nav">
								<div id="slick-nav-4" class="products-slick-nav"></div>
							</div>
						</div>

						<div class="products-widget-slick" data-nav="#slick-nav-4">
							<div>
								<!-- product widget -->
								<?
									$url = $site_url."script/api/list_product.php?category=6&from=0&to=5";
									$url = file_get_contents($url);
									
									$new_products = json_decode($url, true);
									for($i = 1; $i <= count($new_products); $i++){
										echo('
											<div class="product-widget">
												<div class="product-img">
													<img src="'.$new_products[$i]['image_promo'].'" alt="">
												</div>
												<div class="product-body">
													<a href="store.php?category='.$new_products[$i]['category']['id'].'" class="product-category">'.$new_products[$i]['category']['name'].'</a>
													<h3 class="product-name"><a href="product.php?id='.$new_products[$i]['id'].'">'.$new_products[$i]['name'].'</a></h3>
										');
										if($new_products[$i]['sale'] != 0){
											echo('<h4 class="product-price">'.$new_products[$i]['price'] * ((100-$new_products[$i]['sale']) / 100).'₽ <del class="product-old-price">'.$new_products[$i]['price'].'₽</del></h4>');
										}else{
											echo('<h4 class="product-price">'.$new_products[$i]['price'].'₽</h4>');
										}
										echo('
												</div>
											</div>
										');
									}
								?>
								
								<!-- /product widget -->
							</div>
						</div>
					</div>

					<div class="clearfix visible-sm visible-xs"></div>

					<div class="col-md-4 col-xs-6">
						<div class="section-title">
							<h4 class="title">Новые мониторы</h4>
							<div class="section-nav">
								<div id="slick-nav-5" class="products-slick-nav"></div>
							</div>
						</div>

						<div class="products-widget-slick" data-nav="#slick-nav-5">
							<div>
								<!-- product widget -->
								<?
									$url = $site_url."script/api/list_product.php?category=12&from=0&to=5";
									$url = file_get_contents($url);
									
									$new_products = json_decode($url, true);
									for($i = 1; $i <= count($new_products); $i++){
										echo('
											<div class="product-widget">
												<div class="product-img">
													<img src="'.$new_products[$i]['image_promo'].'" alt="">
												</div>
												<div class="product-body">
													<a href="store.php?category='.$new_products[$i]['category']['id'].'" class="product-category">'.$new_products[$i]['category']['name'].'</a>
													<h3 class="product-name"><a href="product.php?id='.$new_products[$i]['id'].'">'.$new_products[$i]['name'].'</a></h3>
										');
										if($new_products[$i]['sale'] != 0){
											echo('<h4 class="product-price">'.$new_products[$i]['price'] * ((100-$new_products[$i]['sale']) / 100).'₽ <del class="product-old-price">'.$new_products[$i]['price'].'₽</del></h4>');
										}else{
											echo('<h4 class="product-price">'.$new_products[$i]['price'].'₽</h4>');
										}
										echo('
												</div>
											</div>
										');
									}
								?>
								
								<!-- /product widget -->
							</div>
						</div>
					</div>

				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /SECTION -->

		<!-- NEWSLETTER -->
		<div id="newsletter" class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
					<div class="col-md-12">
						<div class="newsletter">
							<p>Подпишитесь на <strong>РАССЫЛКУ</strong></p>
							<form>
								<input class="input" type="email" placeholder="Введите Ваш Email">
								<button class="newsletter-btn"><i class="fa fa-envelope"></i> Подписаться</button>
							</form>
							<ul class="newsletter-follow">
								<li>
									<a href="#"><i class="fa fa-facebook"></i></a>
								</li>
								<li>
									<a href="#"><i class="fa fa-twitter"></i></a>
								</li>
								<li>
									<a href="#"><i class="fa fa-instagram"></i></a>
								</li>
								<li>
									<a href="#"><i class="fa fa-pinterest"></i></a>
								</li>
							</ul>
						</div>
					</div>
				</div>
				<!-- /row -->
			</div>
			<!-- /container -->
		</div>
		<!-- /NEWSLETTER -->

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
