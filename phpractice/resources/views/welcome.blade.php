<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>

    <style>
        body {
            overflow: hidden;
            height: 90vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            border: 2px solid blue;
            width: 50%;
            height: 50vh;
            display: flex;
            flex-direction: column;
        }

        h1 {
            text-align: center;
            margin-left: 20px;
        }

        .info-text {
            margin-left: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 20px;
            justify-content: center;
            align-items: center;
            margin-top: auto;
            transform: translate(0, -90px);
        }

        input {
            height: 45px;
            width: 90%;
            padding: 10px;
            box-sizing: border-box;
        }
    </style>

</head>

<body>

    <div class="container">
        <h1>Register</h1>

        <div>
            <p class="info-text">Fill out every fields:</p>
        </div>

        <form action="" autocomplete="off">

            <input type="text" style="display:none">
            <input type="password" style="display:none">

            <input type="text" name="user_name" placeholder="Please enter your name" autocomplete="off">

            <input type="email" name="user_email" placeholder="Enter your email" autocomplete="off">

            <input type="password" name="user_password" placeholder="Enter your password" autocomplete="new-password">

        </form>

    </div>

</body>
</html>
