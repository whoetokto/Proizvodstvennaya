@extends('layouts.default')

@section('content')
<body style="background-image: url('https://i.ibb.co/xqg0M9gd/be3fcd6e-e890-4b44-a354-2ea7ad9e9938-1.png'); background-size: cover; background-repeat: no-repeat; background-position: center; image-rendering: pixelated;">
    

    <div class="container" style="display: flex; flex-direction: row; justify-content: center;  align-items: center;">
        <div class="art-container-one" style="background-color: #efe5da; width: 36.7vw; height: 94.5vh; " >
            <div class="text" style="padding: 250px 100px 0 100px; display: flex; flex-direction: column; align-items: center; justify-content: center;">
                <h1 style="font-weight: bold; font-family: 'Tiny5', sans-serif; color: #3c3b3c">
                    О НАС</h1>
                <p style="font-family: 'Tiny5', sans-serif; font-size: 20px; font-weight: 500; color: #3c3b3c">
Мы — платформа для художников и их аудитории. <br><br>
Здесь можно купить уникальный мерч и заказать творческие услуги напрямую у авторов. <br><br>

Мы поддерживаем авторский стиль, честное сотрудничество и живое творчество без посредников.</p>
            
            <div class="buttons" style="diaplay: flex; justify-content: center; margin-top: 20px; flex-direction: row;">
                <button style="background-color: #bb6fd1;  border: 3px solid #bb6fd1; ; color: white; margin: 5px; padding: 5px 20px; font-family: 'Tiny5', sans-serif;" onclick="window.location.href='/merch'">Купить мерч</button>
                <button style="background-color: #efe5da;  border: 3px solid #3c3b3c; ; color: #3c3b3c; margin: 5px; padding: 5px 20px; font-family: 'Tiny5', sans-serif;" onclick="window.location.href='/uslugi'">
                    Заказать услугу</button>
            </div>
        </div>
        </div>
       
    </div>
 </body> 
@endsection