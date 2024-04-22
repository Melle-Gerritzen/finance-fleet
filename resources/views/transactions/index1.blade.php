@extends("layout.app")

@section("title", "transactions")

@section("content")


<div class="formnav">
    <form method="post" action="{{ route('transactions.store') }}">
        @csrf
        <label for="fname">description</label>
        <input type="text" id="fname" name="description"><br><br>
        <label for="fname">amount</label>
        <input type="number" id="fname" name="amount"><br><br>
        <label for="fname">date</label>
        <input type="date" id="date" name="date">
        <label for="fname">Category:</label>
        <select id="category" name="category_id">Your categories
            <option value="0" selected="">None</option>
            @foreach($catagories as $catagory)
                <option value="{{$catagory->id}}" selected="">{{$catagory->name}}</option>)
            @endforeach
        </select>
        <input type="submit" value="create">
    </form>
    @foreach($transactions as $transaction)
        {{ $transaction->descriptions }}
        {{ $transaction->amount }}
        {{ $transaction->date }}
        {{ $transaction->category }}
    @endforeach
</div>

@endsection
