@extends('layouts.default')

@section('content')
<body style="
background-image:url('https://i.ibb.co/xqg0M9gd/be3fcd6e-e890-4b44-a354-2ea7ad9e9938-1.png');
background-size:cover;
">

<div style="
width:80%;
margin:4vw auto;
display:flex;
gap:30px;
flex-wrap:wrap;
font-family:'Tiny5',sans-serif;
color:white;
">

@if($services->isEmpty())
    <p>Услуг пока нет</p>
@endif

@foreach($services as $service)
    <div style="
    width:240px;
    background:#efe5da58;
    padding:15px;
    border-radius:15px;
    text-align:center;
    ">

        @if($service->image)
            <img src="{{ asset('storage/'.$service->image) }}"
                 style="width:100%; height:160px; object-fit:cover; border-radius:10px;">
        @endif

        <h3>{{ $service->title }}</h3>

        @if($service->price_from)
            <p>от {{ $service->price_from }} ₽</p>
        @endif

        <form action="{{ route('cart.service.add', $service) }}" method="POST">
    @csrf
    <button style="
        width:100%;
        background:#bb6fd1;
        border:3px solid #8f42a4;
        color:white;
    ">
        В корзину
    </button>
</form>


       @if(
    $service->artist &&
    $service->artist->user &&
    $service->artist->user->profile &&
    $service->artist->user->profile->social_link
)
    <a href="{{ $service->artist->user->profile->social_link }}"
       target="_blank"
       rel="noopener">
        <button style="
            width:100%;
            margin-top:6px;
            background:#6fb9ff;
            border:3px solid #3a78b5;
            color:white;
        ">
            Написать
        </button>
    </a>
@else
    <button disabled style="
        width:100%;
        margin-top:6px;
        background:#888;
        border:3px solid #555;
        color:white;
        cursor:not-allowed;
    ">
        Контакты не указаны
    </button>
@endif

    </div>
@endforeach

</div>
</body>
@endsection