<?
	require_once '../script/settings.php';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Responsive Admin Dashboard Template">
    <meta name="keywords" content="admin,dashboard">
    <meta name="author" content="stacks">
    <!-- The above 6 meta tags *must* come first in the head; any other head content must come *after* these tags -->
    
    <!-- Title -->
    <title>Панель управления - <? echo($site_name); ?></title>

    <!-- Styles -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@100;300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Material+Icons|Material+Icons+Outlined|Material+Icons+Two+Tone|Material+Icons+Round|Material+Icons+Sharp" rel="stylesheet">
    <link href="plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="plugins/perfectscroll/perfect-scrollbar.css" rel="stylesheet">
    <link href="plugins/pace/pace.css" rel="stylesheet">

    
    <!-- Theme Styles -->
    <link href="css/main.min.css" rel="stylesheet">
    <link href="css/custom.css" rel="stylesheet">

    <link rel="icon" type="image/png" sizes="32x32" href="images/neptune.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="images/neptune.png" />

    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
    <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
    <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
    <![endif]-->
</head>
<body>
    <div class="app app-auth-sign-in align-content-stretch d-flex flex-wrap justify-content-end">
        <div class="app-auth-background">

        </div>
        <div class="app-auth-container">
            <div class="logo">
                <a href="index.html"><? echo($site_name); ?></a>
            </div>
            <p class="auth-description">Пожалуйста, авторизуйтесь для управления заказами.</p>

            <div class="auth-credentials m-b-xxl">
                <label for="signInEmail" class="form-label">Имя пользователя</label>
                <input id="user_login_username" type="text" class="form-control m-b-md" id="signInEmail" aria-describedby="signInEmail" placeholder="Введите имя пользователя">

                <label for="signInPassword" class="form-label">Пароль</label>
                <input id="user_login_password" type="password" class="form-control" id="signInPassword" aria-describedby="signInPassword" placeholder="Введите пароль">
            </div>

            <div class="auth-submit">
                <button onClick="user_login();"  class="btn btn-primary">Вход</button>
            </div>
            <div class="divider"></div>
        </div>
    </div>
    
    <!-- Javascripts -->
    <script src="plugins/jquery/jquery-3.5.1.min.js"></script>
    <script src="plugins/bootstrap/js/bootstrap.min.js"></script>
    <script src="plugins/perfectscroll/perfect-scrollbar.min.js"></script>
    <script src="plugins/pace/pace.min.js"></script>
    <script src="js/main.min.js"></script>
    <script src="js/custom.js"></script>
    <script src="js/profile.js"></script>
    <script src="js/cookies.js"></script>
</body>
</html>