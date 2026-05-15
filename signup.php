<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Đăng ký thành viên</title>
    <link rel="stylesheet" href="style.css?v=2"> <script src="ajax.js"></script> </head>
<body>
    <div class="container">
        <h2>Đăng ký hệ thống</h2>
        <div style="text-align: left;">
            <label>Tên đăng nhập:</label>
            <input type="text" id="username" placeholder="Nhập tên đăng nhập...">
            <span id="info"></span>
        </div>
        <br>
        <label>Mật khẩu:</label>
        <input type="password" id="password" placeholder="Nhập mật khẩu">
        <button>Đăng ký</button>
    </div>

    <script>
        document.getElementById('username').onblur = function() {
            var user = this.value;
            if (user == "") {
                document.getElementById('info').innerHTML = "";
                return;
            }

            var xmlhttp = ajaxRequest();
            var url = "checkuser.php?user=" + encodeURIComponent(user) + "&nocache=" + Math.random();

            xmlhttp.onreadystatechange = function() {
                if (this.readyState == 4 && this.status == 200) {
                    document.getElementById('info').innerHTML = this.responseText;
                }
            };
            xmlhttp.open("GET", url, true);
            xmlhttp.send();
        };
    </script>
</body>
</html>