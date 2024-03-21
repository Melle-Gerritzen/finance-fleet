@extends("layout/main")

@section("title", "login")

@section("content")

    <div class="errorauth">
        @if(isset($errors))
            @foreach ($errors->all() as $error)
                <div class="errormessage">{{ $error }}</div>
            @endforeach
        @endif
    </div>

    <div class="login">
    <form action="/login" method='post'>
        @csrf
        <h1>Login</h1>
        <label for="e-mail">E-mail </label> <br>
        <input type="text" name="email" id="e-mail"> <br>
        <label for="password">Password </label> <br>
        <input type="password" name="password" id="password"> <br>
        <label for="record_active">Remember me </label> <br>
        <input type="checkbox" name="record_active" id="record_active" value="1">
        <div class="button">
        <input type="submit" value="Login">
        </div>
        <a href="register">Don't have a account yet?</a>
    </form>
</div>
@endsection

