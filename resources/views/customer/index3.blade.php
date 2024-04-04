@extends("layout.app")

@section("title", "customers")

@section("content")

<body>
    <div class="customer border">
        <form method="post" action=
        @csrf
        <h1>Customer</h1>
        <label for="name">Name:</label>
            <input type="text" id="name" name="name"><br><br>
        <label for="email">Email:</label>
            <input type="email" id="email" name="email"><br><br>
        <label for="phone">Phone:</label>
            <input type="number" id="phone" name="phone"><br><br>
        <input type="submit" value="create">
        </form>
    </div>
</body>

@endsection
