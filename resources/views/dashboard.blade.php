@extends("layout.app")

@section("title", "dashboard")

@section("content")

    <script>
        function categoriesFilter(currentValue) {
            let elements = document.querySelectorAll(".categories")
            currentValue = parseInt(currentValue)


            elements.forEach((elm) => {
                elm.value === currentValue ? elm.style.display = "block" : elm.style.display = "none"
            })

        }
    </script>

    <div class="category border">
        <form action="{{ route('dashboard') }}">
            <label for="fname">date</label>
            <input type="date" id="date" name="date">
            <label for="fname">Category:</label>
            <select onchange="categoriesFilter(this.value)" id="category" name="category_id">Your categories
                <option value="0" selected="">None</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}" selected="">{{$category->name}}</option>)
                @endforeach
            </select>


            <input type="submit" value="show">

            @foreach($transactions as $transaction)
                <lu>
                    <li value="{{$transaction->catagory_id}}" class="categories">
                        {{ $transaction->date }} {{$transaction->descriptions}}
                    </li>
                </lu>
            @endforeach
        </form>
    </div>

@endsection
