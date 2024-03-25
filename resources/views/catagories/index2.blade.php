@extends("layout.app")

@section("title", "dashboard")

@section("content")

    <body>
    <div class="category border">
        <form method="post" action="{{ route('$catagories.store') }}">
            @csrf
            <h1>Category</h1>
            <label for="fname">First name:</label>
            <input type="text" id="fname" name="fname"><br><br>
            <input type="submit" value="Submit">
        </form>
        @foreach($catagories as $catagorie)
            {{ $catagories->name }}
        @endforeach
    </div>
    </body>

@endsection
