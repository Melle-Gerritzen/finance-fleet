@extends("layout/main")

@section("title", "login")

@section("content")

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
        <div class="button">
        <input type="submit" value="Login">
        </div>
        <div class="button">
        <input  type="button"  value="Register" onclick="window.location.href='/auth/register'">
        </div>
    </form>
</div>
@endsection

