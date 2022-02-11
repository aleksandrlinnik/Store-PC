<!-- HEADER -->
<header>
			<!-- TOP HEADER -->
			<div id="top-header">
				<div class="container">
					<ul class="header-links pull-left">
						<li><a href="#"><i class="fa fa-phone"></i> +380 (71) 000-00-00</a></li>
						<li><a href="#"><i class="fa fa-envelope-o"></i> info@stuchenkov.com</a></li>
						<li><a href="#"><i class="fa fa-map-marker"></i> пр. Театральный, д. 13</a></li>
					</ul>
					<ul class="header-links pull-right">
						<li><a href="my.php"><i class="fa fa-user-o"></i> Мой аккаунт</a></li>
					</ul>
				</div>
			</div>
			<!-- /TOP HEADER -->

			<!-- MAIN HEADER -->
			<div id="header">
				<!-- container -->
				<div class="container">
					<!-- row -->
					<div class="row">
						<!-- LOGO -->
						<div class="col-md-3">
							<div class="header-logo">
								<a href="/" class="logo">
									<img src="./img/logo.png" alt="">
								</a>
							</div>
						</div>
						<!-- /LOGO -->

						<!-- SEARCH BAR -->
						<div class="col-md-6">
							<div class="header-search">
								<form method="GET" action="store.php">
									<select style="max-width: 150px;" class="input-select" name="category">
										<option value="">Все категории</option>
										<?
											$url = $site_url."script/api/list_product_category.php";
											$url = file_get_contents($url);
											
											$category_list = json_decode($url, true);
											for($i = 1; $i <= count($category_list); $i++){
												echo('
													<option value="'.$category_list[$i]['id'].'">'.$category_list[$i]['name'].'</option>
												');
											}
										?>
									</select>
									<input name="search" class="input" placeholder="Введите текст для поиска" value="<? echo($_GET['search']); ?>">
									<button class="search-btn">Найти</button>
								</form>
							</div>
						</div>
						<!-- /SEARCH BAR -->

						<!-- ACCOUNT -->
						<div class="col-md-3 clearfix">
							<div class="header-ctn">
								<!-- Cart -->
								<?
									$url = $site_url."script/api/list_cart.php?username=$_COOKIE[username]&password=$_COOKIE[password]";
									$url = file_get_contents($url);
									
									$list_cart = json_decode($url, true);

									if($_COOKIE['username'] == "" || $_COOKIE['password'] == ""){

									}else{
										echo('
										<div class="dropdown">
										<a class="dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
											<i class="fa fa-shopping-cart"></i>
											<span>Корзина</span>
											<div class="qty">'.count($list_cart).'</div>
										</a>
										<div class="cart-dropdown">
											<div class="cart-list">
										');
										$price = 0;
										for($i = 1; $i <= count($list_cart); $i++){
											$price = $price + $list_cart[$i]['price'];
											echo('
												<div class="product-widget">
													<div class="product-img">
														<img src="'.$list_cart[$i]['image_promo'].'" alt="">
													</div>
													<div class="product-body">
														<h3 class="product-name"><a href="product.php?id='.$list_cart[$i]['id'].'">'.$list_cart[$i]['name'].'</a></h3>
														<h4 class="product-price"><span class="qty"></span>'.$list_cart[$i]['price'].'₽</h4>
													</div>
													<button onClick="delCart('.$list_cart[$i]['id'].');" class="delete"><i class="fa fa-close"></i></button>
												</div>
											');
										}
										echo('
											</div>
												<div class="cart-summary">
													<small>'.count($list_cart).' элемента(-ов)</small>
													<h5>Итог: '.$price.'₽</h5>
												</div>
												<div class="cart-btns">
													<a href="cart.php">Корзина</a>
													<a href="checkout.php">Оформить  <i class="fa fa-arrow-circle-right"></i></a>
												</div>
											</div>
										</div>
										');
									}
									
								?>
								


										
								<!-- /Cart -->

								<!-- Menu Toogle -->
								<div class="menu-toggle">
									<a href="#">
										<i class="fa fa-bars"></i>
										<span>Меню</span>
									</a>
								</div>
								<!-- /Menu Toogle -->
							</div>
						</div>
						<!-- /ACCOUNT -->
					</div>
					<!-- row -->
				</div>
				<!-- container -->
			</div>
			<!-- /MAIN HEADER -->
		</header>
		<!-- /HEADER -->

		<!-- NAVIGATION -->
		<nav id="navigation">
			<!-- container -->
			<div class="container">
				<!-- responsive-nav -->
				<div id="responsive-nav">
					<!-- NAV -->
					<ul class="main-nav nav navbar-nav">
						<li><a href="/">Главная</a></li>
						<li><a href="store.php">Магазин</a></li>
						<li><a href="geo.php">Адреса выдачи</a></li>
					</ul>
					<!-- /NAV -->
				</div>
				<!-- /responsive-nav -->
			</div>
			<!-- /container -->
		</nav>
		<!-- /NAVIGATION -->