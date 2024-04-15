@extends("layout.app")

@section("title", "dashboard")

@section("content")


    <div class="category border">
        <form method="post" action="{{ route('catagories.store') }}">
            @csrf
            <h1>Category</h1>
            <label for="name">Name:</label>
            <input type="text" id="name" name="name"><br><br>
            <input type="submit" value="create">
        </form>
        @foreach($catagories as $catagory)
            {{ $catagory->name }}

        <a href="{{route("catagories.edit",$catagory)}}">edit</a>
        <a >delete</a>

        @endforeach
    </div>


@endsection
