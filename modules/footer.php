<!-- FOOTER -->
<footer id="footer">
			<!-- top footer -->
			<div class="section">
				<!-- container -->
				<div class="container">
					<!-- row -->
					<div class="row">
						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">О нас</h3>
								<p>Разработка web-сайта для магазина компьютерной периферии и комплектующих.</p>
								<ul class="footer-links">
									<li><a href="#"><i class="fa fa-map-marker"></i>пр. Театральный, д. 13</a></li>
									<li><a href="#"><i class="fa fa-phone"></i>+380 (71) 000-00-00</a></li>
									<li><a href="#"><i class="fa fa-envelope-o"></i>info@stuchenkov.com</a></li>
								</ul>
							</div>
						</div>

						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">Категории</h3>
								<ul class="footer-links">
									<?
										$url = $site_url."script/api/list_product_category.php";
										$url = file_get_contents($url);
										
										$category_list = json_decode($url, true);
										for($i = 1; $i <= 5; $i++){
											echo('
												<li><a href="store.php?category='.$category_list[$i]['id'].'">'.$category_list[$i]['name'].'</a></li>
											');
										}
									?>
								</ul>
							</div>
						</div>

						<div class="clearfix visible-xs"></div>

						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">Информация</h3>
								<ul class="footer-links">
									<li><a href="#">О нас</a></li>
									<li><a href="#">Пуннкты выдачи</a></li>
								</ul>
							</div>
						</div>

						<div class="col-md-3 col-xs-6">
							<div class="footer">
								<h3 class="footer-title">Сервис</h3>
								<ul class="footer-links">
									<li><a href="my.php">Мой аккаунт</a></li>
									<li><a href="cart.php">Корзина</a></li>
								</ul>
							</div>
						</div>
					</div>
					<!-- /row -->
				</div>
				<!-- /container -->
			</div>
			<!-- /top footer -->

			<!-- bottom footer -->
			<div id="bottom-footer" class="section">
				<div class="container">
					<!-- row -->
					<div class="row">
						<div class="col-md-12 text-center">
							<ul class="footer-payments">
								<li><a href="#"><i class="fa fa-cc-visa"></i></a></li>
								<li><a href="#"><i class="fa fa-credit-card"></i></a></li>
								<li><a href="#"><i class="fa fa-cc-paypal"></i></a></li>
								<li><a href="#"><i class="fa fa-cc-mastercard"></i></a></li>
								<li><a href="#"><i class="fa fa-cc-discover"></i></a></li>
								<li><a href="#"><i class="fa fa-cc-amex"></i></a></li>
							</ul>
						</div>
					</div>
						<!-- /row -->
				</div>
				<!-- /container -->
			</div>
			<!-- /bottom footer -->
		</footer>
		<!-- /FOOTER -->
										
		<script src="../js/cookies.js"></script>
		<script src="../js/Cart.js"></script>
		<script src="../js/profile.js"></script>