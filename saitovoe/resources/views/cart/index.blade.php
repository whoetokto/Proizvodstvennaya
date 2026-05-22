@extends('layouts.default')

@section('content')
<body style="background-image: url('https://i.ibb.co/xqg0M9gd/be3fcd6e-e890-4b44-a354-2ea7ad9e9938-1.png'); background-size: cover; background-repeat: no-repeat; background-position: center;font-family:'Tiny5',sans-serif;color:white;">

<div style="width:80%; margin:4vw auto;">

    <h1 style="margin-bottom:30px;">Корзина</h1>

    @if($items->isEmpty())
        <p>Корзина пуста</p>
    @else

    <div style="display:flex; flex-direction:column; gap:20px;">

        @foreach($items as $item)

@php
    $model = $item->product ?? $item->service;
@endphp

@if(!$model)
    @continue
@endif

<div style="display:flex; align-items:center; gap:20px; background:#efe5da58; padding:15px; border-radius:15px;">

    @if(!empty($model->image))
        <img src="{{ asset('storage/'.$model->image) }}"
             style="width:120px;height:120px;object-fit:cover;border-radius:10px;">
    @else
        <div style="width:120px;height:120px;background:#333;border-radius:10px;
                    display:flex;align-items:center;justify-content:center;">
            no image
        </div>
    @endif

    <div style="flex:1;">
        <h3>{{ $model->title }}</h3>
        <p>
            {{ $item->price ?? $model->price }} ₽
        </p>
    </div>

    <div style="display:flex; align-items:center; gap:10px;">
        <form action="{{ route('cart.decrease', $item->id) }}" method="POST">
            @csrf
            <button>−</button>
        </form>

        <span>{{ $item->quantity }}</span>

        <form action="{{ route('cart.increase', $item->id) }}" method="POST">
            @csrf
            <button>+</button>
        </form>
    </div>

    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
        @csrf
        <button>✖</button>
    </form>

</div>
@endforeach

    </div>

    <div style="
        margin-top:30px;
        background:#efe5da58;
        padding:20px;
        border-radius:15px;
        display:flex;
        justify-content:space-between;
        align-items:center;
    ">
        <h2>Итого: {{ $total }} ₽</h2>

        <form action="{{ route('cart.checkout') }}" method="POST">
            @csrf
            <button style="
                background:#bb6fd1;
                border:3px solid #8f42a4;
                color:white;
                padding:12px 30px;
                font-size:18px;
                cursor:pointer;
            ">
                Оплатить
            </button>
        </form>
    </div>

    @endif

</div>
</body>
@endsection