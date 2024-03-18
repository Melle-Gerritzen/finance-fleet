@extends("layout.app")

@section("title", "savings")

@section("content")
<div class="savings">

    <form>
    <label for="fname">First name:</label>
    <input type="text" id="fname" name="fname"><br><br>
        <label for="fname">Amount:</label>
        <input type="text" id="fname" name="fname"><br><br>
        <button>Create</button>
    </form>
</div>
@endsection
