@extends("layout.app")

@section("title", "transactions")

@section("content")


<div class="formnav">
    <form method="post" action="{{ route('transactions.store') }}">
        @csrf
        <label for="fname">description</label>
        <input type="text" id="fname" name="fname"><br><br>
        <label for="fname">amount</label>
        <input type="text" id="fname" name="amount"><br><br>
        <label for="fname">date</label>
        <input type="date" id="date" name="date">
        <label for="category_id">Category:</label>
        <select id="category_id" name="category_id">Your categories
            <option value="0" selected="">None</option>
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
