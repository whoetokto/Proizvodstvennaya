<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&family=Manufacturing+Consent&family=Tiny5&display=swap" rel="stylesheet">

<div class="container-menu" style="background-color: #efe5da; width: 15vw; height: 94.5vh; border-right: 2px solid rgba(89, 82, 90, 0.36); border-left: 2px solid rgba(89, 82, 90, 0.36)" >
    <div class="buttons" style="display:flex; flex-direction: column; justify-content: space-around; align-items: left; height: 60%;">
        <button style="font-family: 'Tiny5', sans-serif; font-size: 1.5em; background-color: transparent; border: none; margin-top: 1.5em; margin-left: 1.5em; color: #504951;" onclick="window.location.href='/dashboard-artist'">ПРОФИЛЬ</button>
         <button style="font-family: 'Tiny5', sans-serif; font-size: 1.5em; background-color: transparent; border: none; margin-top: 1.5em; margin-left: 1.5em; color: #504951;" onclick="window.location.href='{{ route('artist.items') }}'">МОИ УСЛУГИ/ТОВАРЫ</button>
         <button style="font-family: 'Tiny5', sans-serif; font-size: 1.5em; background-color: transparent; border: none; margin-top: 1.5em; margin-left: 1.5em; color: #504951;" onclick="window.location.href='/orders'">МОИ ЗАКАЗЫ</button>
           <button style="font-family: 'Tiny5', sans-serif; font-size: 1.5em; background-color: transparent; border: none; margin-top: 1.5em; margin-left: 1.5em; color: #504951;" onclick="window.location.href='{{ route('favorites.index') }}'">ИЗБРАННОЕ</button>
            <form method="POST" action="{{ route('logout') }}" style="display: inline; margin-left: 4.5em;">
                @csrf
                <button type="submit" style="font-family: 'Tiny5', sans-serif; font-size: 1.5em; background-color: transparent; border: none; color: #504951; cursor: pointer;">
                    ВЫЙТИ
                </button>
            </form>
    </div>
</div>