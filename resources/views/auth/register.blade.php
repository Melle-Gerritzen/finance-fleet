<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

<form action="/member" method='post'>
    @csrf
    <label for="name"> Name </label> <br>
    <input type="text" name="name" id="name"> <br>
    <label for="e-mail">E-mail </label> <br>
    <input type="text" name="e-mail" id="e-mail"> <br>

    <label for="record_active">Record active </label> <br>
    <input type="checkbox" name="record_active" id="record_active" value="1">

    <input type="submit" value="Create">

</form>

</body>
</html>
