@extends('layouts.default')

@section('content')
<body style="
background-image:url('https://i.ibb.co/xqg0M9gd/be3fcd6e-e890-4b44-a354-2ea7ad9e9938-1.png');
background-size:cover;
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

<h1 style="margin-bottom:20px;">Мои товары и услуги</h1>

<div style="display:flex; gap:15px; margin-bottom:30px;">
    <button onclick="openModal('product')" class="add-btn">
        Добавить товар
    </button>

    <button onclick="openModal('service')" class="add-btn ser">
        Добавить услугу
    </button>
</div>

<h2 style="margin-bottom:15px;">Товары</h2>

<div style="display:flex;gap:25px;flex-wrap:wrap;">
@forelse($products as $product)
    <div style="
        width:220px;
        background:#efe5da58;
        padding:15px;
        border-radius:15px;
        text-align:center;
        opacity: {{ $product->is_active ? '1' : '0.4' }};
    ">

        <img src="{{ asset('storage/'.$product->image) }}"
             style="width:100%;height:150px;object-fit:cover;border-radius:10px;">

        <h3>{{ $product->title }}</h3>
        <p>{{ $product->price }} ₽</p>

        @if(!$product->is_active)
            <p style="color:#ff6f6f;">НЕ АКТИВЕН</p>
        @endif

        <form action="{{ route('product.toggle', $product) }}" method="POST">
            @csrf
            <button style="
                width:100%;
                background:{{ $product->is_active ? '#ff6f6f' : '#6fff9a' }};
                border:3px solid #b62f2f;
                color:white;
                cursor:pointer;
            ">
                {{ $product->is_active ? 'Деактивировать' : 'Активировать' }}
            </button>
        </form>

    </div>
@empty
    <p>Товаров нет</p>
@endforelse
</div>

<hr style="margin:40px 0;border:2px solid #bb6fd1;">

<h2 style="margin:30px 0 15px;">Услуги</h2>

<div style="display:flex; flex-wrap:wrap; gap:15px;">
@forelse($services as $service)
    <div style="
        width:180px;
        background:#efe5da58;
        border-radius:12px;
        padding:10px;
        text-align:center;
        {{ !$service->is_active ? 'opacity:0.5;' : '' }}
    ">

        <div style="font-size:16px;">
            {{ $service->title }}
        </div>

        <div style="font-size:14px; margin-bottom:6px;">
            от {{ $service->price_from }} ₽
        </div>

        @if(!$service->is_active)
            <div style="color:#ff6f6f; font-size:12px;">НЕ АКТИВНА</div>
        @endif

        <form action="{{ route('service.toggle', $service) }}" method="POST">
            @csrf
            <button style="
                width:100%;
                background:#ff6f6f;
                border:2px solid #b62f2f;
                color:white;
                font-size:12px;
                cursor:pointer;
            ">
                {{ $service->is_active ? 'Деактивировать' : 'Активировать' }}
            </button>
        </form>
    </div>
@empty
    <p>Услуг нет</p>
@endforelse
</div>

</div>
</div>
<div id="modal-bg" style="
display:none;
position:fixed;
top:0;left:0;
width:100%;height:100%;
background:rgba(0,0,0,0.6);
z-index:1000;
">

<div style="
background:#2b1d33;
width:360px;
margin:10% auto;
padding:20px;
border-radius:15px;
color:white;
position:relative;
">

<button onclick="closeModal()" style="
position:absolute;
top:10px;right:12px;
background:none;
border:none;
color:white;
font-size:18px;
cursor:pointer;
">✖</button>
<div id="product-form" style="display:none; font-family:'Tiny5',sans-serif;">
    <h3>Добавить товар</h3>

    <form action="{{ route('product.store') }}"
      method="POST"
      enctype="multipart/form-data">
    @csrf
    <label>Название товара</label>
    <input type="text" name="title" required><br><br>
    <label>Цена товара</label>
    <input type="number" name="price" required><br><br>
    <label>Тип товара</label>
    <select name="type" required>
        <option value="physical">Физический</option>
        <option value="digital">Цифровой</option>
    </select><br><br>
    <label>Фото товара</label>
    <input type="file" name="image">

    <button type="submit">Добавить товар</button>
</form>
</div>
<div id="service-form" style="display:none; font-family:'Tiny5',sans-serif;">
    <h3>Добавить услугу</h3>

    <form action="{{ route('service.store') }}" method="POST">
        @csrf

        <input name="title" placeholder="Название услуги" required><br><br>
        <input type="number" name="price_from" placeholder="Цена от"><br><br>

        <button class="add-btn blue">Создать</button>
    </form>
</div>

</div>
</div>
<style>
.add-btn{
    padding:10px 18px;
    background: #bb6fd1;
    border:3px solid #7e3393;
    font-family:'Tiny5',sans-serif;
    cursor:pointer;
    color: white
}
.add-btn.ser{
    background:#efe5da;
    border-color: #9a7a57 ;
    color: black
}
input{
    width:100%;
    padding:8px;
    border:none;
}
</style>

<script>
function openModal(type){
    document.getElementById('modal-bg').style.display = 'block';
    document.getElementById('product-form').style.display = 'none';
    document.getElementById('service-form').style.display = 'none';

    if(type === 'product'){
        document.getElementById('product-form').style.display = 'block';
    } else {
        document.getElementById('service-form').style.display = 'block';
    }
}
function closeModal(){
    document.getElementById('modal-bg').style.display = 'none';
}
</script>

</body>
@endsection