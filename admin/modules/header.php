<?
    $url = $site_url . "script/api/user_login.php?username=$_COOKIE[username]&password=$_COOKIE[password]";
    $url = file_get_contents($url);
    $user_info = json_decode($url, true);
    
    if ($user_info['error'] != "") {
        header("Location: login.php");
        exit();
    }
?>

<div class="app-sidebar">
    <div class="logo">
        <a href="index.html" class="logo-icon"><span class="logo-text"><? echo ($site_name); ?></span></a>
        <div class="sidebar-user-switcher user-activity-online">
            <a href="#">
                <span class="user-info-text">Здравствуйте<br><span class="user-state-info"><? echo ($user_info['user_name']); ?></span></span>
            </a>
        </div>
    </div>
    <div class="app-menu">
        <ul class="accordion-menu">
            <li class="">
                <a href="/admin" class=""><i class="material-icons-two-tone">dashboard</i>Панель управления</a>
            </li>
            <li>
                <a href="product_category.php"><i class="material-icons-two-tone">inbox</i>Категории товаров</a>
            </li>
            <li>
                <a href="products.php"><i class="material-icons-two-tone">view_list</i>Товары</a>
            </li>
            <li>
                <a href="orders.php"><i class="material-icons-two-tone">list_alt</i>Заказы</a>
            </li>
            <li>
                <a href="comm.php"><i class="material-icons-two-tone">question_answer</i>Комментарии</a>
            </li>
            <li>
                <a href="users.php"><i class="material-icons-two-tone">supervisor_account</i>Пользователи</a>
            </li>
            <li>
                <a href="cart.php"><i class="material-icons-two-tone">supervisor_account</i>Корзина пользователей</a>
            </li>
        </ul>
    </div>
</div>
<div class="app-container">
    <div class="search">
        <form>
            <input class="form-control" type="text" placeholder="Введите текст для поиска" aria-label="Search">
        </form>
        <a href="#" class="toggle-search"><i class="material-icons">close</i></a>
    </div>
    <div class="app-header">
        <nav class="navbar navbar-light navbar-expand-lg">
            <div class="container-fluid">
                <div class="navbar-nav" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link hide-sidebar-toggle-button" href="#"><i class="material-icons">first_page</i></a>
                        </li>
                        <li class="nav-item dropdown hidden-on-mobile">
                            <a class="nav-link dropdown-toggle" href="#" id="addDropdownLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="material-icons">add</i>
                            </a>
                            <ul class="dropdown-menu" aria-labelledby="addDropdownLink">
                                <li><a class="dropdown-item" href="#">Новый заказ</a></li>
                                <li><a class="dropdown-item" href="#">Новый товар</a></li>
                                <li><a class="dropdown-item" href="#">Новая категория</a></li>
                            </ul>
                        </li>
                    </ul>
                </div>
                <div class="d-flex">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link toggle-search" href="#"><i class="material-icons">search</i></a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>