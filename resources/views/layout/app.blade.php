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

<div class="sidenav">
    <div>
    <a href="/"><img id="dashlogo" src="/images/logo.png"> </a>
    </div>

    <div class="dropdown">
        <select class="select-box">
            <option value="option1">Select Bank Account</option>
            <option value="option2">New Bank Account</option>
        </select>
    </div>

<div></div>
    <a href="/dashboard"><? xml version = "1.0" ?>
    <a href="{{ route('dashboard') }}/d"><img class="navicons" src="/images/icondashboard.png" alt="bank account icon"> Dashboard</a>
    <a href="{{ route('bankaccount') }}/d"><img class="navicons" src="/images/iconbankaccount.png" alt="bank account icon"> Bank Account</a>
    <a href="{{ route('transactions') }}/d"><img class="navicons" src="/images/icontransactions.png" alt="bank account icon"> Transactions</a>
    <a href="{{ route('savings') }}/d"><img class="navicons" src="/images/iconsavings.png" alt="bank account icon"> Savings</a>
    <a href="{{ route('category') }}/d"><img class="navicons" src="/images/iconcategory.png" alt="bank account icon"> Category's</a>
    <a href="{{ route('profile') }}/d"><img class="navicons" src="/images/iconprofile.png" alt="bank account icon"> Profile</a>
    <a href="/"><img class="naviconslogout" src="/images/iconlogout.png" alt="bank account icon"> Logout</a>
</div>



