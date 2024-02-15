<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/css/app.css'])
</head>
<body>
<div class="login">
    <form action="/user" method='post'>
        @csrf
        <h1>Login</h1>
        <label for="e-mail">E-mail </label> <br>
        <input type="text" name="e-mail" id="e-mail"> <br>
        <label for="password">Password </label> <br>
        <input type="password" name="password" id="password"> <br>
        <label for="record_active">Remember me </label> <br>
        <input type="checkbox" name="record_active" id="record_active" value="1">

        <input type="submit" value="Login">

    </form>
</div>
</body>
</html>
