@extends('layouts.default')

@section('content')
<body style="background-image: url('https://i.ibb.co/xqg0M9gd/be3fcd6e-e890-4b44-a354-2ea7ad9e9938-1.png'); background-size: cover; background-repeat: no-repeat; background-position: center">
    
<div style="display: flex; height: 94.5vh;">
    <div style="width: 20vw;">
        @include('def-artist-panel')
    </div>

    <div style="
        width:40vw;
        height:40vh;
        background-color:#efe5da58;
        padding:20px;
        margin-top:6vw;
        border-radius:20px;
        display:flex;
        align-items:flex-start;
    ">

@php
    $user = auth()->user();
@endphp

<form action="{{ route('profile.update') }}"
      method="POST"
      enctype="multipart/form-data"
      style="display:flex; gap:45px; width:100%;">

    @csrf
    @method('PATCH')

    
    <div style="display:flex; flex-direction:column; align-items:center;">

        <img
            src="{{ $user->profile && $user->profile->avatar
                    ? asset('storage/' . $user->profile->avatar)
                    : asset('images/default.png') }}"
            style="
                width:15vw;
                height:15vw;
                border-radius:50%;
                object-fit:cover;
                background:#fff;
                border:3px solid #8f42a4;
                margin-bottom:10px;
            "
        >

        <input type="file" name="avatar" accept="image/*"
               style="
                background-color:#bb6fd1;
                border:3px solid #8f42a4;
                color:white;
                padding:5px;
                font-family:'Tiny5',sans-serif;
                width:14vw;
               ">
    </div>

 
    <div style="display:flex; flex-direction:column; font-family:'Tiny5',sans-serif; color:white;">

        <h1 style="font-weight:bold">{{ $user->username }}</h1>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Роль:</strong>
            {{ $user->role === 'artist' ? 'Художник' : 'Покупатель' }}
        </p>

       
        <label style="margin-top:10px;">Новый никнейм</label>
        <input type="text"
               name="username"
               value="{{ $user->username }}"
               style="
                width:14vw;
                padding:6px;
                border:3px solid #8f42a4;
                font-family:'Tiny5',sans-serif;
               ">

       
        <label style="margin-top:10px;">Ссылка на соцсеть</label>
        <input type="text"
               name="social_link"
               placeholder="https://instagram.com/..."
               value="{{ $user->profile->social_link ?? '' }}"
               style="
                width:14vw;
                padding:6px;
                border:3px solid #8f42a4;
                font-family:'Tiny5',sans-serif;
               ">

        
        <div style="margin-top:15px;">
            <button type="submit"
                    style="
                    background:#bb6fd1;
                    border:3px solid #8f42a4;
                    color:white;
                    padding:6px 14px;
                    font-family:'Tiny5',sans-serif;
                    cursor:pointer;
                    ">
                Сохранить изменения
            </button>
        </div>

    </div>

</form>
</div>
</div>
</body>
@endsection