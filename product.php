<?
require_once 'script/settings.php';

$url = $site_url . "script/api/product.php?id=$_GET[id]";
$url = file_get_contents($url);
$product = json_decode($url, true);

if ($product['id'] != $_GET['id']) {
	$url_404 = $site_url . "404.php";
	header("Location: $url_404");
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

	<title><? echo ($product['name']); ?> - Магазин - <? echo ($site_name); ?></title>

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
					<ul class="breadcrumb-tree">
						<li><a href="/">Главная</a></li>
						<li><a href="store.php">Магазин</a></li>
						<li><a href="store.php?category=<? echo ($product['category']['id']); ?>"><? echo ($product['category']['name']); ?></a></li>
						<li class="active"><? echo ($product['name']); ?></li>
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
				<!-- Product main img -->
				<div class="col-md-5 col-md-push-2">
					<div id="product-main-img">
						<div class="product-preview">
							<img src="<? echo ($product['image_promo']); ?>" alt="">
						</div>
					</div>
				</div>
				<!-- /Product main img -->

				<!-- Product thumb imgs -->
				<div class="col-md-2  col-md-pull-5">
					<div id="product-imgs">
						<div class="product-preview">
							<img src="<? echo ($product['image_promo']); ?>" alt="">
						</div>
					</div>
				</div>
				<!-- /Product thumb imgs -->

				<!-- Product details -->
				<div class="col-md-5">
					<div class="product-details">
						<h2 class="product-name"><? echo ($product['name']); ?></h2>
						<div>
							<?
							if ($product['sale'] != 0) {
								echo ('<h3 class="product-price">' . $product['price'] * ((100 - $product['sale']) / 100) . '₽ <del class="product-old-price">' . $product['price'] . '₽</del></h3>');
							} else {
								echo ('<h3 class="product-price">' . $product['price'] . '₽</h3>');
							}

							if ($product['status'] == 1) {
								echo ('<span class="product-available">В наличии</span>');
							} else {
								echo ('<span class="product-available">Нет в наличии</span>');
							}
							?>
						</div>
						<p><? echo ($product['description']); ?></p>

						<div class="add-to-cart">
							<button onClick="addCart(<? echo($_GET['id']); ?>);" class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> Добавить в корзину</button>
						</div>

						<ul class="product-links">
							<li>Категория:</li>
							<li><a href="store.php?category=<? echo ($product['category']['id']); ?>"><? echo ($product['category']['name']); ?></a></li>
						</ul>
						<ul class="product-links">
							<li>Артикул:</li>
							<li><a><? echo ($product['article_number']); ?></a></li>
						</ul>
					</div>
				</div>
				<!-- /Product details -->

				<!-- Product tab -->
				<div class="col-md-12">
					<div id="product-tab">
						<!-- product tab nav -->
						<ul class="tab-nav">
							<li class="active"><a data-toggle="tab" href="#tab1">Описание</a></li>
							<li><a data-toggle="tab" href="#tab2">Характеристики</a></li>
							<li><a data-toggle="tab" href="#tab3">Оценки и комментарии</a></li>
						</ul>
						<!-- /product tab nav -->

						<!-- product tab content -->
						<div class="tab-content">
							<!-- tab1  -->
							<div id="tab1" class="tab-pane fade in active">
								<div class="row">
									<div class="col-md-12">
										<p><? echo ($product['description']); ?></p>
									</div>
								</div>
							</div>
							<!-- /tab1  -->

							<!-- tab2  -->
							<div id="tab2" class="tab-pane fade in">
								<div class="row">
									<div class="col-md-12">
										<div class="table-responsive">
											<table class="table table-striped table-hover">
												<thead>
													<tr>
														<th scope="col">№ п/п</th>
														<th scope="col">Характеристка</th>
														<th scope="col">Значение</th>
													</tr>
												</thead>
												<tbody>
													<?
													$url = $site_url . "script/api/product_features.php?id=$product[id]";
													$url = file_get_contents($url);

													$product_features = json_decode($url, true);
													for ($i = 1; $i <= count($product_features); $i++) {
														echo ('
														<tr>
															<th scope="row">' . $i . '</th>
															<td>' . $product_features[$i]['name'] . '</td>
															<td>' . $product_features[$i]['content'] . '</td>
														</tr>
													');
													} ?>

												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
							<!-- /tab2  -->

							<!-- tab3  -->
							<div id="tab3" class="tab-pane fade in">
								<div class="row">
									<!-- Rating -->
									<?
										$url = $site_url . "script/api/product_evaluation.php?id=$product[id]";
										$url = file_get_contents($url);

										$product_evaluation = json_decode($url, true);
										$product_evaluation['k'] = $product_evaluation['Evaluation_5'] + $product_evaluation['Evaluation_4'] + $product_evaluation['Evaluation_3'] + $product_evaluation['Evaluation_2'] + $product_evaluation['Evaluation_1'];
									?>
									<div class="col-md-3">
										<div id="rating">
											<div class="rating-avg">
												<span><? echo($product_evaluation['Average_rating']); ?></span>
												<div class="rating-stars">
												<?
													$star = round($product_evaluation['Average_rating'], 0);
													for($i = 1; $i <= $star; $i++){
														echo('<i class="fa fa-star"></i>');
													}
													$star = 5 - $star;
													for($i = 1; $i <= $star; $i++){
														echo('<i class="fa fa-star-o"></i>');
													}
												?>
												</div>												
											</div>
											<ul class="rating">
												<li>
													<div class="rating-stars">
														<i class="fa fa-star"></i>
														<i class="fa fa-star"></i>
														<i class="fa fa-star"></i>
														<i class="fa fa-star"></i>
														<i class="fa fa-star"></i>
													</div>
													<div class="rating-progress">
														<div style="width: <? echo(($product_evaluation['Evaluation_5'] / $product_evaluation['k']) * 100); ?>%;"></div>
													</div>
													<span class="sum"><? echo($product_evaluation['Evaluation_5']); ?></span>
												</li>
												<li>
													<div class="rating-stars">
														<i class="fa fa-star"></i>
														<i class="fa fa-star"></i>
														<i class="fa fa-star"></i>
														<i class="fa fa-star"></i>
														<i class="fa fa-star-o"></i>
													</div>
													<div class="rating-progress">
														<div style="width: <? echo(($product_evaluation['Evaluation_4'] / $product_evaluation['k']) * 100); ?>%;"></div>
													</div>
													<span class="sum"><? echo($product_evaluation['Evaluation_4']); ?></span>
												</li>
												<li>
													<div class="rating-stars">
														<i class="fa fa-star"></i>
														<i class="fa fa-star"></i>
														<i class="fa fa-star"></i>
														<i class="fa fa-star-o"></i>
														<i class="fa fa-star-o"></i>
													</div>
													<div class="rating-progress">
													<div style="width: <? echo(($product_evaluation['Evaluation_3'] / $product_evaluation['k']) * 100); ?>%;"></div>
													</div>
													<span class="sum"><? echo($product_evaluation['Evaluation_3']); ?></span>
												</li>
												<li>
													<div class="rating-stars">
														<i class="fa fa-star"></i>
														<i class="fa fa-star"></i>
														<i class="fa fa-star-o"></i>
														<i class="fa fa-star-o"></i>
														<i class="fa fa-star-o"></i>
													</div>
													<div class="rating-progress">
													<div style="width: <? echo(($product_evaluation['Evaluation_2'] / $product_evaluation['k']) * 100); ?>%;"></div>
													</div>
													<span class="sum"><? echo($product_evaluation['Evaluation_2']); ?></span>
												</li>
												<li>
													<div class="rating-stars">
														<i class="fa fa-star"></i>
														<i class="fa fa-star-o"></i>
														<i class="fa fa-star-o"></i>
														<i class="fa fa-star-o"></i>
														<i class="fa fa-star-o"></i>
													</div>
													<div class="rating-progress">
													<div style="width: <? echo(($product_evaluation['Evaluation_1'] / $product_evaluation['k']) * 100); ?>%;"></div>
													</div>
													<span class="sum"><? echo($product_evaluation['Evaluation_1']); ?></span>
												</li>
											</ul>
										</div>
									</div>
									<!-- /Rating -->

									<!-- Reviews -->
									<div class="col-md-6">
										<div id="reviews">
											<ul class="reviews">
											<?
												$url = $site_url . "script/api/product_comments.php?id=$product[id]";
												$url = file_get_contents($url);

												$product_comments = json_decode($url, true);
												for ($i = 1; $i <= count($product_comments); $i++) {
													echo ('
													<li>
														<div class="review-heading">
															<h5 class="name">'.$product_comments[$i]['user_name'].' '.$product_comments[$i]['user_surname'].'</h5>
															<p class="date">'.date_format(date_create($product_comments[$i]['datetime']), 'd.m.Y в H:i').'</p>
														</div>
														<div class="review-body">
															<p>'.$product_comments[$i]['comment'].'</p>
														</div>
													</li>
												');
											} ?>
											</ul>
										</div>
									</div>
									<!-- /Reviews -->

									<!-- Review Form -->
									<?
										if($_COOKIE['username'] == "" || $_COOKIE['password'] == ""){
											echo('<div class="col-md-3"><a href="/login.php">Авторизуйтесь</a>, чтобы оставить комментарий.</div>');
										}else{
											echo('
												<div class="col-md-3">
													<div id="review-form">
														<form class="review-form">
															<textarea id="comments_text" class="input" placeholder="Ваш комментарий"></textarea>
															<!-- <div class="input-rating">
																<span>Ваша оценка: </span>
																<div class="stars">
																	<input id="star5" name="rating" value="5" type="radio"><label for="star5"></label>
																	<input id="star4" name="rating" value="4" type="radio"><label for="star4"></label>
																	<input id="star3" name="rating" value="3" type="radio"><label for="star3"></label>
																	<input id="star2" name="rating" value="2" type="radio"><label for="star2"></label>
																	<input id="star1" name="rating" value="1" type="radio"><label for="star1"></label>
																</div>
															</div>-->
															<button onClick="addComm('.$_GET['id'].');" class="primary-btn">Отправить</button>
														</form>
													</div>
												</div>
											');
										}
									?>
									
									<!-- /Review Form -->
								</div>
							</div>
							<!-- /tab3  -->
						</div>
						<!-- /product tab content  -->
					</div>
				</div>
				<!-- /product tab -->
			</div>
			<!-- /row -->
		</div>
		<!-- /container -->
	</div>
	<!-- /SECTION -->

	<!-- Section -->
	<div class="section">
		<!-- container -->
		<div class="container">
			<!-- row -->
			<div class="row">

				<div class="col-md-12">
					<div class="section-title text-center">
						<h3 class="title">Похожие продукты</h3>
					</div>
				</div>
				<!-- Products tab & slick -->
				<div class="col-md-12">
					<div class="row">
						<div class="products-tabs">
							<!-- tab -->
							<div id="tab1" class="tab-pane active">
								<div class="products-slick" data-nav="#slick-nav-1">
									<!-- product -->
									<?
									$category_id = $product['category']['id'];
									$url = $site_url . "script/api/list_product.php?from=0&to=8&category=$category_id";
									$url = file_get_contents($url);

									$new_products = json_decode($url, true);
									for ($i = 1; $i <= count($new_products); $i++) {
										echo ('
													<div class="product">
														<div class="product-img" style="width: 260px;height: 260px;background-size: contain;background-position: center;background-repeat: no-repeat;background-image: url(' . $new_products[$i]['image_promo'] . ');">
															<div class="product-label">
												');
										if ($new_products[$i]['sale'] != 0) {
											echo ('<span class="sale">-' . $new_products[$i]['sale'] . '%</span>');
										}
										echo ('
															</div>
														</div>
														<div class="product-body">
															<a href="store.php?category=' . $new_products[$i]['category']['id'] . '" class="product-category">' . $new_products[$i]['category']['name'] . '</a>
															<h3 class="product-name"><a href="product.php?id=' . $new_products[$i]['id'] . '">' . $new_products[$i]['name'] . '</a></h3>
												');
										if ($new_products[$i]['sale'] != 0) {
											echo ('<h4 class="product-price">' . $new_products[$i]['price'] * ((100 - $new_products[$i]['sale']) / 100) . '₽ <del class="product-old-price">' . $new_products[$i]['price'] . '₽</del></h4>');
										} else {
											echo ('<h4 class="product-price">' . $new_products[$i]['price'] . '₽</h4>');
										}
										echo ('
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
	<!-- /Section -->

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