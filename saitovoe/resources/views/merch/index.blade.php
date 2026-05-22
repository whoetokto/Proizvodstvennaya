@extends('layouts.default')

@section('content')
<body style="background-image:url('https://i.ibb.co/xqg0M9gd/be3fcd6e-e890-4b44-a354-2ea7ad9e9938-1.png');
background-size:cover;">

@php
    $user = auth()->user();
@endphp

<div style="
width:80%;
margin:4vw auto;
display:flex;
flex-wrap:wrap;
gap:30px;
font-family:'Tiny5',sans-serif;
color:white;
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
             style="width:100%; height:160px; object-fit:cover; border-radius:10px;">

        <h3>{{ $product->title }}</h3>
        <p>{{ $product->price }} ₽</p>

        <form action="{{ route('cart.add', $product->id) }}" method="POST">
            @csrf
            <button style="
                width:100%;
                margin-bottom:5px;
                background:#bb6fd1;
                border:3px solid #8f42a4;
                color:white;
            ">
                В корзину
            </button>
        </form>

        <form action="{{ route('favorite.toggle', $product->id) }}" method="POST">
            @csrf

            @if($user && $user->favorites->contains($product->id))
                <button style="
                    width:100%;
                    background:#ff6fa5;
                    border:3px solid #c53f70;
                    color:white;
                ">
                    Убрать из избранного
                </button>
            @else
                <button style="
                    width:100%;
                    background:#ff6fa5;
                    border:3px solid #c53f70;
                    color:white;
                ">
                    В избранное
                </button>
            @endif

        </form>
    </div>
@endforeach

</div>
</body>
@endsection