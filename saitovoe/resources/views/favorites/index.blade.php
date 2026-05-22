@extends('layouts.default')

@section('content')
<body style="
background-image:url('https://i.ibb.co/xqg0M9gd/be3fcd6e-e890-4b44-a354-2ea7ad9e9938-1.png');
background-size:cover;
background-position:center;
">

<div style="display:flex;">

    <div style="width:20vw;">
        @include('def-artist-panel')
    </div>

    <div style="
        width:80%;
        margin:4vw auto;
        font-family:'Tiny5',sans-serif;
        color:white;
    ">

        <h1 style="margin-bottom:30px;">Избранное</h1>

        @if($products->isEmpty())
            <p>Вы ещё ничего не добавили в избранное</p>
        @else

        <div style="
            display:flex;
            gap:30px;
            flex-wrap:wrap;
        ">

            @foreach($products as $product)
                <div style="
                    width:220px;
                    background:#efe5da58;
                    padding:15px;
                    border-radius:15px;
                    text-align:center;
                ">

                    <img src="{{ asset('storage/'.$product->image) }}"
                         style="
                         width:100%;
                         height:160px;
                         object-fit:cover;
                         border-radius:10px;
                         margin-bottom:10px;
                         ">

                    <h3>{{ $product->title }}</h3>
                    <p>{{ $product->price }} ₽</p>

                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                        @csrf
                        <button style="
                            width:100%;
                            background:#bb6fd1;
                            border:3px solid #8f42a4;
                            color:white;
                            margin-bottom:6px;
                        ">
                            В корзину
                        </button>
                    </form>

                    <form action="{{ route('favorite.toggle', $product->id) }}" method="POST">
                        @csrf
                        <button style="
                            width:100%;
                            background:#ff6fa5;
                            border:3px solid #8f42a4;
                            color:white;
                        ">
                            Убрать из избранного
                        </button>
                    </form>

                </div>
            @endforeach

        </div>
        @endif

    </div>
</div>

</body>
@endsection