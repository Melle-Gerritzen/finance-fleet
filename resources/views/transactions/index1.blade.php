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
        <label for="fname">category</label>
        <input type="text" id="fname" name="category"><br><br>
        <input type="submit" value="create">
    </form>
    @foreach($transactions as $transaction)
        {{ $transaction->description }}
        {{ $transaction->amount }}
        {{ $transaction->date }}
        {{ $transaction->category }}
    @endforeach
</div>

@endsection
