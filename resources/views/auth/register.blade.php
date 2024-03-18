@extends("layout/main")

@section("title", "register")

@section("content")

    <div class="errorauth">
        @if(isset($errors))
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        @endif
    </div>


    <div class="register">

        <form action="/register" method='post'>
            @csrf
            <h1>Register</h1>
            <label for="name"> Name </label> <br>
            <input type="text" name="name" id="name"> <br>
            <label for="e-mail">E-mail </label> <br>
            <input type="text" name="email" id="email"> <br>
            <label for="password">Password </label> <br>
            <input type="password" name="password" id="password"> <br>
            <label for="repeat password">Repeat password </label> <br>
            <input type="password" name="password_confirmation" id="password_confirmation"> <br>
            <input type="submit" value="Register" >

        </form>
    </div>
@endsection




