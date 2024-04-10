@extends("layout.app")

@section("title", "savings")

@section("content")
<div class="savings">
    <form method="post" action="{{ route('savings.store') }}">
        @csrf
    <label for="fname">First name:</label>
    <input type="text" id="fname" name="fname"><br><br>
        <label for="amount">Amount:</label>
        <input type="number" id="amount" name="amount"><br><br>
        <input type="submit" value="create">
    </form>

    @foreach($savings as $saving)
        {{ $saving->name }} {{ $saving->amount }}
    @endforeach
</div>

@endsection
