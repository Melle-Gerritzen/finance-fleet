@extends("layout.app")

@section("title", "dashboard")

@section("content")
    <label for="fname">Category:</label>
    <select id="category" name="category_id">Your categories
        <option value="0" selected="">None</option>
        @foreach($catagories as $catagory)
            <option value="0" selected="">{{$catagory->name}}</option>)
        @endforeach
    </select>

@endsection
