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
<<form method="post" action="{{ route('customers.update',$customer) }}">
    @csrf
    @method('put')
    <h1>Customer</h1>
    <label for="name ">Name:</label>
    <input type="text" value="{{$customer->name}}" id="name" name="name"><br><br>
    <label for="email">Email:</label>
    <input type="email" value="{{$customer->email}}" id="email" name="email"><br><br>
    <label for="phone">Phone:</label>
    <input type="number" value="{{$customer->phone}}" id="phone" name="phone"><br><br>
    <input type="submit" value="submit">
</form>
{{--<div class="login">--}}
{{--<label for="name">New Name:</label>--}}
{{--<input type="text" id="name" name="name"><br><br>--}}
{{--<button type="button">save</button>--}}
{{--    </div>--}}
</body>
</html>
