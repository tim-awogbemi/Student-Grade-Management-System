<?php

require('functions.php');
require('authentication.php');

$username = "";
$password = "";

$error_username = "";
$error_password = "";
$credential_error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = isset($_POST["username"]) ? trim($_POST["username"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";

    // check creentials
    if (empty($error_username) && empty($error_password)) {
        $db = new Database($username, $password);
        if ($db->connect()) {
            logon($username, $password);
        } else {
            $error_username = "";
            $error_password = "";
            $credential_error = "Incorrect username/password.";
        }
    }
}
?>

<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Login</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&display=swap');

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Roboto", sans-serif;
            font-optical-sizing: auto;
            font-weight: 600;
            font-style: normal;
            font-variation-settings:
                "wdth" 100;
        }

        body {
            background: url(bg.jpg);
            background-size: cover;
        }

        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            position: relative;
        }

        .box {
            width: 450px;
            height: 480px;
            background: #fff;
            backdrop-filter: blur(20px);
            border-radius: 30px;
            padding: 40px;
            box-shadow: 2px 2px 15px 2px rgba(0, 0, 0, 0.1),
                -2px -0px 15px 2px rgba(0, 0, 0, 0.1);
            z-index: 10;
        }

        .header header {
            display: flex;
            justify-content: right;
        }

        .header p {
            font-size: 25px;
            font-weight: 800;
            margin-top: 10px;
        }

        .input-box {
            display: flex;
            flex-direction: column;
            margin: 10px 0;
            position: relative;
        }

        i {
            font-size: 22px;
            position: absolute;
            top: 32px;
            right: 12px;
            color: #595b5e;
        }

        input {
            height: 40px;
            border: 2px solid rgb(153, 157, 158);
            border-radius: 7px;
            margin: 5px 0;
            outline: none;
        }

        .input-field {
            font-weight: 500;
            padding: 0 40px 0 10px;
            font-size: 17px;
            color: #333;
            background: transparent;
            transition: all .3s ease-in-out;
        }

        .input-field:focus {
            border: 2px solid rgb(89, 53, 180);
        }

        .input-field:focus~i {
            color: rgb(89, 53, 180);
        }

        .input-submit {
            background: #1e263a;
            border: none;
            color: #fff;
            cursor: pointer;
            transition: all .3s ease-in-out;
        }

        .input-submit:hover {
            background: #122b71;
        }
    </style>

</head>

<body>
    <!--[if lt IE 7]>
            <p class="browsehappy">You are using an <strong>outdated</strong> browser. Please <a href="#">upgrade your browser</a> to improve your experience.</p>
        <![endif]-->

    <div class="container">
        <form method="POST">
            <div class="box">
                <div class="header">
                    <p>Login</p>
                </div>
                <div class="input-box">
                    <label for="username">Username</label>
                    <input type="text" name="username" class="input-field" id="username" required>
                    <i class="bx bx-envelope"></i>
                </div>
                <div class="input-box">
                    <label for="password">Password</label>
                    <input type="password" name="password" class="input-field" id="password" required>
                    <i class="bx bx-lock"></i>
                </div>
                <div class="input-box">
                    <input type="submit" class="input-submit" value="SIGN IN">
                </div>

                <div class="wrapper"></div>
        </form>
    </div>

    <script src="" async defer></script>
</body>

</html>