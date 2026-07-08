<!DOCTYPE html>
<html lang="en">
<?php 
session_start();
include('./admin/db_connect.php');

if(isset($_SESSION['login_id'])) {
    header("location:dashboard.php");
    exit();
}
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VNHS EVENT</title>
    <link rel="icon" href="./admin/images/logo.png" type="image/x-icon">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="wrapper">
        <div class="form-header">
            <div class="titles">
                <div class="title-login">Login</div>
                <div class="title-register">Register</div>
            </div>
        </div>

        <!-- LOGIN FORM -->
        <form id="loginForm" class="login-form">
            <div class="input-box">
                <input type="text" class="input-field" id="log-username" name="username" required>
                <label class="label">Username</label>
                <i class='bx bx-envelope icon'></i>
            </div>
            <div class="input-box">
                <input type="password" class="input-field" id="log-pass" name="password" required>
                <label class="label">Password</label>
                <i class='bx bx-lock-alt icon'></i>
            </div>
            <div class="input-box">
                <button type="submit" class="btn-submit">Sign In<i class='bx bx-log-in'></i></button>
            </div>
            <div id="loginMessage"></div>
            <div class="switch-form">
                <span>Don't have an account? <a href="#" onclick="registerFunction()">Register</a></span>
            </div>
        </form>

        <!-- REGISTER FORM -->
        <form id="registerForm" class="register-form">
            <div class="input-box">
                <input type="text" class="input-field" id="reg-name" name="username" required>
                <label class="label">Username</label>
                <i class='bx bx-user icon'></i>
            </div>
            <div class="input-box">
                <input type="password" class="input-field" id="reg-pass" name="password" required>
                <label class="label">Password</label>
                <i class='bx bx-lock-alt icon'></i>
            </div>
            <div class="input-box">
                <input type="text" class="input-field" id="reg-fullname" name="fullname" required>
                <label class="label">Fullname</label>
                <i class='bx bx-envelope icon'></i>
            </div>
            <div class="input-box">
                <input type="text" class="input-field" id="reg-year-section" name="year_section" required>
                <label class="label">Year & Section</label>
                <i class='bx bx-envelope icon'></i>
            </div>
            <div class="input-box">
                <button type="submit" class="btn-submit">Sign Up <i class='bx bx-user-plus'></i></button>
            </div>
            <div id="registerMessage"></div>
        </form>
    </div>
    <script src="js/script.js"></script>
    <script>
        $(document).ready(function () {
            $("#registerForm").submit(function (e) {
                e.preventDefault();
                let formData = new FormData(this);

                $.ajax({
                    url: "register.php",
                    type: "POST",
                    data: formData,
                    contentType: false,
                    processData: false,
                    dataType: "json",
                    success: function (data) {
                        $("#registerMessage").html(
                            `<p style="color: ${data.status === 'success' ? 'green' : 'red'};">${data.message}</p>`
                        );
                        if (data.status === "success") {
                            setTimeout(() => window.location.href = "index.php", 1500);
                        }
                    }
                });
            });
            $("#loginForm").submit(function (e) {
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                url: "login.php",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                dataType: "json",
                success: function (data) {
                    $("#loginMessage").html(
                        `<p style="color: ${data.status === 'success' ? 'green' : 'red'};">${data.message}</p>`
                    );
                    if (data.status === "success") {
                        setTimeout(() => window.location.href = "dashboard.php", 1000);
                    }
                },
                error: function (xhr, status, error) {
                    console.error("AJAX Error:", xhr.responseText);
                }
            });
        });
        });
    </script>
</body>
</html>
