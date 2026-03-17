<!DOCTYPE html>
<html>
<head>
    <title>Email Verification</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f8f9fa;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .box {
            background: #fff;
            padding: 30px;
            border-radius: 6px;
            text-align: center;
            width: 400px;
            box-shadow: 0 0 10px rgba(0,0,0,.1);
        }
        a {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 20px;
            background: #28a745;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Hello {{ $name }} 👋</h2>

    <p>Please verify your email address by clicking the button below.</p>

    <a href="{{ $link }}">Verify Email</a>

    <p>If you did not create an account, ignore this email.</p>
</div>

</body>
</html>
