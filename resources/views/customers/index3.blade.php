@extends("layout.app")

@section("title", "customers")

@section("content")


    <div class="customer border">
        <form method="post" action="{{ route('customers.store') }}">
        @csrf
        <h1>Customer</h1>
        <label for="name ">Name:</label>
            <input type="text" id="name" name="name"><br><br>
        <label for="email">Email:</label>
            <input type="email" id="email" name="email"><br><br>
        <label for="phone">Phone:</label>
            <input type="number" id="phone" name="phone"><br><br>
        <input type="submit" value="create">
        </form>

        @foreach($customers as $customer)
        {{$customer->name }}
        {{$customer->email }}
        {{$customer->phone }}

        <a href="{{route("customers.edit",$customer)}}">edit</a>
        <a >delete</a>

        <form action="{{route('customers.destroy',$customer)}}" method="post">
                @csrf
                @method("delete")
                <input type="submit" value="Verwijderen">


        @endforeach
    </div>


@endsection
