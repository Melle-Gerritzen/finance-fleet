@extends("layout.app")

@section("title", "banks")

@section("content")

    <body>
        <div class="banksborder">
        <form method="post" action="{{route('banks.store')}}">
            @csrf
            <h1>Banks</h1>
            <label for="title">Title:</label>
                <input type="text" id="title" name="title"><br><br>
            <label for="adress">Head office address:</label>
                 <input type="adress" id="adress" name="adress"><br><br>
            <label for="phonenum">Telephone number:</label>
                 <input type="phonenum" id="phonenum" name="phonenum"><br><br>
                 <input type="submit" value="save">
        </form>

            @foreach($banks as $bank)
                {{$bank->title}}
                {{$bank->adress}}
                {{$bank->phonenum}}

                <a href="{{route("banks.edit",$bank)}}">edit</a> <a >delete</a>
                <form action="{{route('banks.destroy',$bank)}}" method="post">
                    @csrf @method("delete")
                    <input type="submit" value="Verwijderen">
            @endforeach
    </div>
    </body>
@endsection
