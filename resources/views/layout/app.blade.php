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

<div class="sidenav">
    <div>
    <a href="/"><img id="dashlogo" src="/images/logo.png"> </a>
    </div>

    <div>
        <a href="/dashboard"><img class="navicons" src="/images/icondashboard.png" alt="bank account icon">
            Dashboard</a>
        <a href="/bankaccount"><img class="navicons" src="/images/iconbankaccount.png" alt="bank account icon"> Bank
            Account</a>
        <a href="/transactions"><img class="navicons" src="/images/icontransactions.png" alt="bank account icon">
            Transactions</a>
        <a href="/savings"><img class="navicons" src="/images/iconsavings.png" alt="bank account icon"> Savings</a>
        <a href="/category"><img class="navicons" src="/images/iconcategory.png" alt="bank account icon"> Category's</a>
        <a href="/profile"><img class="navicons" src="/images/iconprofile.png" alt="bank account icon"> Profile</a>
        <div class="logout">
        <form action="/logout" method="POST">
            @csrf
        <button><img class="logout" src="/images/iconlogout.png" alt="bank account icon"> Logout</button>
        </form>
        </div>
    </div>
</div>
@yield('content')
</body>
</html>
