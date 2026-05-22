@extends('layouts.default')

@section('content')
<body style="
background-image:url('https://i.ibb.co/xqg0M9gd/be3fcd6e-e890-4b44-a354-2ea7ad9e9938-1.png');
background-size:cover;
background-repeat:no-repeat;
background-position:center;
">

@php
    $user = auth()->user();
@endphp

<div style="display:flex; height:94.5vh;">

    <div style="width:20vw;">
        @include('def-artist-panel')
    </div>

    <div style="
        width:60vw;
        margin:4vw auto;
        background:#efe5da58;
        padding:30px;
        border-radius:20px;
        font-family:'Tiny5',sans-serif;
        color:white;
        overflow-y:auto;
    ">

        <h1 style="margin-bottom:20px;">Мои товары и услуги</h1>

        <div style="margin-bottom:40px;">
            <h2>Добавить товар</h2>

            <form action="{{ route('artist.products.store') }}" method="POST"
                  style="display:flex; flex-direction:column; gap:10px;">
                @csrf

                <input name="title" placeholder="Название товара" required
                       style="padding:8px; border:3px solid #8f42a4;">

                <textarea name="description" placeholder="Описание"
                          style="padding:8px; border:3px solid #8f42a4;"></textarea>

                <input type="number" step="0.01" name="price" placeholder="Цена"
                       required style="padding:8px; border:3px solid #8f42a4;">

                <select name="type" required
                        style="padding:8px; border:3px solid #8f42a4;">
                    <option value="physical">Физический</option>
                    <option value="digital">Цифровой</option>
                </select>

                <label style="display:flex; gap:10px; align-items:center;">
                    <input type="checkbox" name="is_active" checked>
                    Активный товар
                </label>

                <button type="submit"
                        style="
                        background:#bb6fd1;
                        border:3px solid #8f42a4;
                        color:white;
                        padding:10px;
                        cursor:pointer;
                        ">
                    Добавить товар
                </button>
            </form>
        </div>

        <hr style="margin:40px 0; border:2px solid #bb6fd1;">

        <div>
            <h2>Добавить услугу</h2>

            <form action="{{ route('artist.services.store') }}" method="POST"
                  style="display:flex; flex-direction:column; gap:10px;">
                @csrf

                <input name="title" placeholder="Название услуги" required
                       style="padding:8px; border:3px solid #8f42a4;">

                <textarea name="description" placeholder="Описание услуги"
                          style="padding:8px; border:3px solid #8f42a4;"></textarea>

                <input type="number" step="0.01" name="price_from"
                       placeholder="Цена от"
                       style="padding:8px; border:3px solid #8f42a4;">

                <input type="number" name="delivery_days"
                       placeholder="Срок выполнения (дней)"
                       style="padding:8px; border:3px solid #8f42a4;">

                <label style="display:flex; gap:10px; align-items:center;">
                    <input type="checkbox" name="is_active" checked>
                    Активная услуга
                </label>

                <button type="submit"
                        style="
                        background:#bb6fd1;
                        border:3px solid #8f42a4;
                        color:white;
                        padding:10px;
                        cursor:pointer;
                        ">
                    Добавить услугу
                </button>
            </form>
        </div>

    </div>
</div>
</body>
@endsection