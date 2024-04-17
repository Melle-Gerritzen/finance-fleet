@extends("layout.app")

@section("title", "dashboard")

@section("content")
    <div class="category border">
        <label for="fname">date</label>
        <input type="date" id="date" name="date">
        <label for="fname">Category:</label>
        <select id="category" name="category_id">Your categories
            <option value="0" selected="">None</option>

        @foreach($catagories as $catagory)
            <option value="0" selected="">{{$catagory->name}}</option>)
        @endforeach
    </select>
        @foreach($transactions as $transaction)
            {{ $transaction->date }}
        @endforeach

    </div>
@endsection
