function addCart(product) {
    $.ajax({

        url: "../script/api/addCart.php",
        dataType: "json",
        method: "GET",
        data: {
            "username": getCookie('username'),
            "password": getCookie('password'),
            "product_id": product
        },
        success: function (data) {
            console.log(data);
            if (data.status == "product add cart") {
                location.reload();
            } else {
                if (data.error == "user no found" || data.error == "incorrect data") {
                    document.location.href = "login.php";
                } else {
                    alert('Возникла ошибка: ' + data.error);
                }
            }
        }
    });
}

function delCart(product) {
    $.ajax({

        url: "../script/api/delCart.php",
        dataType: "json",
        method: "GET",
        data: {
            "username": getCookie('username'),
            "password": getCookie('password'),
            "product_id": product
        },
        success: function (data) {
            console.log(data);
            if (data.status == "product del cart") {
                location.reload();
            } else {
                if (data.error == "user no found" || data.error == "incorrect data") {
                    document.location.href = "login.php";
                } else {
                    alert('Возникла ошибка: ' + data.error);
                }
            }
        }
    });
}

function addComm(product) {
    event.preventDefault();
    var comm = document.getElementById('comments_text').value;
    $.ajax({

        url: "../script/api/product_comm.php",
        dataType: "json",
        method: "GET",
        data: {
            "username": getCookie('username'),
            "password": getCookie('password'),
            "product_id": product,
            "comm":comm
        },
        success: function (data) {
            console.log(data);
            if (data.status == "comment add") {
                location.reload();
            } else {
                if (data.error == "user no found" || data.error == "incorrect data") {
                    document.location.href = "login.php";
                } else {
                    alert('Возникла ошибка: ' + data.error);
                }
            }
        }
    });
}