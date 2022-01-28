<?
	require_once 'script/settings.php';

	if($_GET['search'] == ""){
		if($_GET['category'] == ""){
			$url = $site_url."script/api/list_product.php?from=0&to=100";
			$url = file_get_contents($url);
			$product = json_decode($url, true);
			$title="Магазин - $site_name";
		}else{
			$url = $site_url."script/api/list_product.php?from=0&to=100&category=$_GET[category]";
			$url = file_get_contents($url);
			$product = json_decode($url, true);
			if($product[1]['category']['id'] != $_GET['category']){
				header("Location: $site_url");
				echo($url);
				exit( );
			}
			$category_name = $product[1]['category']['name'];
			$title="$category_name - Магазин - $site_name";
		}
	}else{
		$url = $site_url."script/api/list_product.php?from=0&to=100&category=$_GET[category]&search=$_GET[search]";
		$url = file_get_contents($url);
		$product = json_decode($url, true);
		$title="Поиск: $_GET[search] - Магазин - $site_name";
	}
	
	

	
?>

<!DOCTYPE html>
<html lang="ru">
	<head>
		<meta charset="utf-8">
		<meta http-equiv="X-UA-Compatible" content="IE=edge">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		 <!-- The above 3 meta tags *must* come first in the head; any other head content must come *after* these tags -->

		 <title><? echo($title); ?></title>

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

		<!-- BREADCRUMB -->
		<div id="breadcrumb" class="section">
			<!-- container -->
			<div class="container">
				<!-- row -->
				<div class="row">
					<div class="col-md-12">
						<ul class="breadcrumb-tree">
						<li><a href="/">Главная</a></li>
							<li class="active">Магазин</li>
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
					<!-- ASIDE -->
					<div id="aside" class="col-md-3">
						<!-- aside Widget -->
						<div class="aside">
							<h3 class="aside-title">Категории</h3>
							<div class="checkbox-filter">
								<?
									$url = $site_url."script/api/list_product_category.php";
									$url = file_get_contents($url);
									
									$category_list = json_decode($url, true);
									for($i = 1; $i <= count($category_list); $i++){
										echo('
											<div class="input-checkbox">
												<a href="store.php?category='.$category_list[$i]['id'].'">'.$category_list[$i]['name'].'</a>
											</div>
										');
									}
								?>
							</div>
						</div>
						<!-- /aside Widget -->
					</div>
					<!-- /ASIDE -->

					<!-- STORE -->
					<div id="store" class="col-md-9">
						<!-- store products -->
						<div class="row">
							
							<!-- product -->
							<!-- <div class="col-md-4 col-xs-6">
								<div class="product">
									<div class="product-img">
										<img src="./img/product01.png" alt="">
										<div class="product-label">
											<span class="sale">-30%</span>
											<span class="new">NEW</span>
										</div>
									</div>
									<div class="product-body">
										<p class="product-category">Category</p>
										<h3 class="product-name"><a href="#">product name goes here</a></h3>
										<h4 class="product-price">$980.00 <del class="product-old-price">$990.00</del></h4>
										
										
									</div>
									<div class="add-to-cart">
										<button class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> add to cart</button>
									</div>
								</div>
							</div> -->
							<?	
											for($i = 1; $i <= count($product); $i++){
												echo('
												<div class="col-md-4 col-xs-6">
													<div class="product">
														<div class="product-img" style="width: 260px;height: 260px;background-size: contain;background-position: center;background-repeat: no-repeat;background-image: url('.$product[$i]['image_promo'].');">
															<div class="product-label">
												');
												if($product[$i]['sale'] != 0){
													echo('<span class="sale">-'.$product[$i]['sale'].'%</span>');
												}
												echo('
															</div>
														</div>
														<div class="product-body">
															<a href="store.php?category='.$product[$i]['category']['id'].'" class="product-category">'.$product[$i]['category']['name'].'</a>
															<h3 class="product-name"><a href="product.php?id='.$product[$i]['id'].'">'.$product[$i]['name'].'</a></h3>
												');
												if($product[$i]['sale'] != 0){
													echo('<h4 class="product-price">'.$product[$i]['price'] * ((100-$product[$i]['sale']) / 100).'₽ <del class="product-old-price">'.$product[$i]['price'].'₽</del></h4>');
												}else{
													echo('<h4 class="product-price">'.$product[$i]['price'].'₽</h4>');
												}
												echo('
														</div>
														<div class="add-to-cart">
															<button onClick="addCart('.$product[$i]['id'].');" class="add-to-cart-btn"><i class="fa fa-shopping-cart"></i> В корзину</button>
														</div>
													</div>
												</div>');
											}
										?>
							<!-- /product -->

							
						</div>
						<!-- /store products -->
					</div>
					<!-- /STORE -->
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
