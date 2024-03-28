@extends("layout.app")

@section("title", "customers")

@section("content")

<body>
    <div class="formnav">
        <form method="post">
        @csrf
        <h1>Customer</h1>
        <label for="name">Name:</label>
         <input type="text" id="name" name="name"><br><br>
        <input type="submit" value="create">
        </form>
    </div>
</body>

@endsection
