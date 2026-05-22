@extends('layouts.default')

@section('content')
<body style="
background-image:url('https://i.ibb.co/xqg0M9gd/be3fcd6e-e890-4b44-a354-2ea7ad9e9938-1.png');
background-size:cover;
background-position:center;
">
<div style="display:flex;">
    <div class="" style="width: 20vw;  min-height: 100vh">
        @include('def-artist-panel')
    </div>
<div style="
width:80%;
margin:4vw auto;
font-family:'Tiny5',sans-serif;
color:white;
">

<h1 style="margin-bottom:30px;">Мои заказы</h1>

@if($orders->isEmpty())
    <p>У вас пока нет заказов</p>
@else
@foreach($orders as $order)
    <div style="
    background:#efe5da58;
    padding:20px;
    border-radius:20px;
    margin-bottom:25px;
    width:60vw;
    ">

        <h3>Заказ №{{ $order->id }}</h3>
        <p>Статус: <b>{{ $order->status }}</b></p>
        <p>Сумма: <b>{{ $order->total_price }} ₽</b></p>

        <hr style="border:1px solid #bb6fd1; margin:10px 0;">

        @foreach($order->items as $item)
            <div style="
            display:flex;
            justify-content:space-between;
            margin-bottom:8px;
            ">

                <span>
                    {{ $item->product?->title ?? $item->service?->title }}
                    × {{ $item->quantity }}
                </span>

                <span>{{ $item->price }} ₽</span>

            </div>
        @endforeach

    </div>
@endforeach
@endif

</div>
</div>
</body>
@endsection