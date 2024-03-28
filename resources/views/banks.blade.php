@extends("layout.app")

@section("title", "banks")

@section("content")

    <body>
    <div class="banksborder">
        <form method="post" action=
            @csrf
            <h1>Banks</h1>
            <label for="title">Title:</label>
            <input type="text" id="title" name="title"><br><br>
            <label for="adress">Head office address:</label>
            <input type="adress" id="adress" name="adress"><br><br>
            <label for="phonenum">Telephone number:</label>
            <input type="phonenum" id="phonenum" name="phonenum"><br><br>
            <label for="headoffice">Head office:</label>
            <input type="headoffice" id="headoffice" name="headoffice"><br><br>
            <input type="submit" value="save">
        </form>
    </div>
    </body>

@endsection
