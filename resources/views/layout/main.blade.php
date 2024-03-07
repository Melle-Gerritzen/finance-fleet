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
            <li><a href="/register" class="clickable-square-small">Sign in</a></li>
            <li><a href="/login" class="clickable-square-small">Log in</a></li>
            <li><a href="/about" class="clickable-square-small-about">About</a></li>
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
