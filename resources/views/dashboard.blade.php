@extends("layout.app")

@section("title", "dashboard")

@section("content")
    <div class="category border">
    <label for="fname">Category:</label>
    <select id="category" name="category_id">Your categories
        
        @foreach($catagories as $catagory)
            <option value="0" selected="">{{$catagory->name}}</option>)
        @endforeach
    </select>
    </div>
@endsection
