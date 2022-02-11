function user_login() {
    event.preventDefault();
    var user_login_username = document.getElementById('user_login_username').value;
    var user_login_password = document.getElementById('user_login_password').value;

    $.ajax({
        url: "../script/api/user_login.php",
        dataType: "json",
        method: "GET",
        data: {
            "username": user_login_username,
            "password": user_login_password
        },
        success: function (data) {
            console.log(data);
            if (data.status == "good") {
                setCookie('username', user_login_username, { 'max-age': 3600 });
                setCookie('password', user_login_password, { 'max-age': 3600 });
                document.location.href = "/admin";
            } else {
                alert('Возникла ошибка: ' + data.error);
            }
        }
    });
}