<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document @yield("title")</title>
    @vite(['resources/css/app.css'])
</head>
<body>
@csrf
<!-- Side navigation -->
<div class="sidenav">
    <a href="/dashboard"><img id="dashlogo" src="/images/logo.png"> </a>
    <a href="/dashboard">dashboard</a>
    <a href="/bankaccount">bank account</a>
    <a href=/transactions>transactions</a>
    <a href="/savings">savings</a>
    <a href="/profile">profile</a>
</div>

</body>
</html>
