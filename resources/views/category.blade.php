@extends("layout.app")

@section("title", "dashboard")

@section("content")

    <body>
    <div class="category border">
        <form>
            <h1>Category</h1>
            <label for="fname">First name:</label>
            <input type="text" id="fname" name="fname"><br><br>
            <input type="submit" value="Submit">
        </form>
    </div>
    </body>

@endsection
