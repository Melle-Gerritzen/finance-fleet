<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield("title")</title>
    @vite(['resources/css/app.css'])
</head>
<body>

<header>
    <nav>
        <ul>
            <a href="/"><img id="logo" src="/images/logo.png"> </a>
            <li><a href="/about">About</a></li>
            <li><a href="/register">Sign in</a></li>
            <li><a href="/login">Log in</a></li>
        </ul>

    </nav>
</header>

<div class="content">
    @if($errors->any())
        <div class="errors">
            @foreach($errors->all() AS $error)
                <p>{{ $error   }}</p>
            @endforeach
        </div>
    @endif

    @yield("content")
</div>
</body>
</html>
