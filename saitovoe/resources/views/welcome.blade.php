<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&family=Manufacturing+Consent&family=Tiny5&display=swap" rel="stylesheet">

@extends('layouts.default')

@section('content')
<body style="background-image: url('https://i.ibb.co/xqg0M9gd/be3fcd6e-e890-4b44-a354-2ea7ad9e9938-1.png'); background-size: cover; background-repeat: no-repeat; background-position: center; image-rendering: pixelated;">
    

    <div class="container" style="display: flex; flex-direction: row ; margin : 0 0 0 0;">
        <div class="art-container-one" style="background-color: #efe5da; width: 36.7vw; height: 94.5vh;" >
            <div class="text" style="padding: 250px 150px 0 100px; display: flex; flex-direction: column;">
                <h1 style="font-weight: bold; font-family: 'Tiny5', sans-serif; color: #3c3b3c">
                    МЕРЧ&nbsp;ОТ&nbsp;ХУДОЖНИКОВ <br> И&nbsp;ТВОРЧЕСКИЕ&nbsp;УСЛУГИ</h1>
                <p style="font-family: 'Tiny5', sans-serif; font-size: 20px; font-weight: 500; color: #3c3b3c">Поддержите&nbsp;независимых&nbsp;художников,<br>покупайте уникальный мерч<br> и заказывайте иллюстрации, <br>созданные&nbsp;специально&nbsp;для&nbsp;вас</p>
            
            <div class="buttons" style="diaplay: flex; justify-content: center; margin-top: 20px; flex-direction: row;">
                <button style="background-color: #bb6fd1;  border: 3px solid #bb6fd1; ; color: white; margin: 5px; padding: 5px 20px; font-family: 'Tiny5', sans-serif;" onclick="window.location.href='/merch'">Купить мерч</button>
                <button style="background-color: #efe5da;  border: 3px solid #3c3b3c; ; color: #3c3b3c; margin: 5px; padding: 5px 20px; font-family: 'Tiny5', sans-serif;" onclick="window.location.href='{{ route('services.index') }}'">
                    Заказать услугу</button>
            </div></div>
        </div>
        <div class="art-container-two" style="width: 100vw; height: 94.5vh; object-fit: cover;">
        </div>
    </div>


 </body> 
@endsection
