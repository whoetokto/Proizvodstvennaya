
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Comfortaa:wght@300..700&family=Manufacturing+Consent&family=Tiny5&display=swap" rel="stylesheet">



<div style="background-color: #201c2c; height: 5.5vh; display: grid; grid-template-columns: 1fr 1fr 1fr 1fr 1fr 1fr 1fr 1fr; grid-template-rows: 1fr;">
    <button style="background-image: url('https://i.ibb.co/HTk6qxHS/d5a6a11e-e3ba-46a2-9948-5cf75946a0af.png'); grid-column: 1; background-repeat: no-repeat; background-position: center; background-size: 60% ; width: 100%; border: none; background-color: transparent;" onclick="window.location.href='/'">
       </button>
    <button style="background-color: transparent; border: none; color: white; font-family: 'Tiny5', sans-serif; font-size: 1.5em;" onclick="window.location.href='/merch'"> 
        <img src="https://i.ibb.co/LdptpBQw/free-icon-shopping-bag-9966053.png" alt="" style="width: 15%">
        Мерч
    </button>
    <button style="background-color: transparent; border: none; color: white; font-family: 'Tiny5', sans-serif; font-size: 1.5em;" onclick="window.location.href='{{ route('services.index') }}'">
        <img src="https://i.ibb.co/1DfQcR4/free-icon-favorite-9966045.png" alt="" style="width: 15%">
        Услуги</button>
    <button style="background-color: transparent; border: none; color: white; font-family: 'Tiny5', sans-serif; font-size: 1.5em;" onclick="window.location.href='/about'">
        <img src="https://i.ibb.co/d4DQch7b/free-icon-chat-balloon-9966331.png" alt="" style="width: 15%">
        О нас</button>
    @guest<button id="loginButton"
style="background-color: #5d3288; border: 3px solid #bb6fd1; color: white;
margin: 5px; padding: 0 8px; grid-column: 7; width: 100%;
height: calc(100% - 10px); cursor: pointer;
display: flex; align-items: center; justify-content: center;
font-family: 'Tiny5', sans-serif; font-size: 1.5em;"
onclick="openModal()">
Войти
</button>@endguest
@auth
@if(auth()->user()->role === 'artist')
    <button style="background-color: #5d3288; border: 3px solid #bb6fd1; color: white;
margin: 5px; padding: 0 8px; grid-column: 7; width: 100%;
height: calc(100% - 10px); cursor: pointer;
display: flex; align-items: center; justify-content: center;
font-family: 'Tiny5', sans-serif; font-size: 1.5em;" onclick="window.location.href='/dashboard-artist'">Панель художника</button>
@else
<button style="background-color: #5d3288; border: 3px solid #bb6fd1; color: white;
margin: 5px; padding: 0 8px; grid-column: 7; width: 100%;
height: calc(100% - 10px); cursor: pointer;
display: flex; align-items: center; justify-content: center;
font-family: 'Tiny5', sans-serif; font-size: 1.5em;">Профиль</button>
@endif
@endauth
    <button style="background-color: transparent;border: none; align-items: center; grid-column: 8; width: 100%; display: flex; justify-content: left; white-space: nowrap; padding-left: 30px" onclick="window.location.href= '{{ route('cart.index') }}'">
        <img src="https://i.ibb.co/67Tcy5r7/free-icon-shopping-cart-3790868.png" alt="" style="width: 15%"> </button>
</div>

<div id="loginModal" class="modal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:1000;">
    
<div class="container" style="display: flex; flex-direction: column; align-items: center; justify-content: center; margin-top: 150px">
    <div class="header_container" style="height: 48px; width:360px; background-color: #bd8ace; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; border: 3px solid black;">
        <img src="https://i.ibb.co/ym9ShXvM/49452cbe-86f3-4576-bc51-bd08e5dc0fc4.png" alt="" style="width:40px; grid-columns: 1; margin:3px 0px 0px 10px;">
        <h3 style=" font-family: 'Tiny5', sans-serif;  grid-columns: 2; margin: 9px 9px 0px 0px;">Авторизация</h3>
        <button class="close" onclick="closeModal()" style=" grid-columns: 3; width:24px; height:24px; background-color: white; border: 3px solid black; font-size: 24px; font-weight: bold; margin: 9px 9px 0px 40px; padding: 10px; align-items: center; justify-content: center; display: flex;">&times;</button>
    </div>
    <div class="container-form" style="background: #fdf9ed;  width:360px; padding:20px; border:3px solid black; font-family:'Tiny5',sans-serif;">
        <form onsubmit="event.preventDefault(); submitLogin(this);" style="display:flex; flex-direction:column; gap:10px;">
            @csrf
           <label>EMAIL</label>
        <input type="email" name="email" required style="padding:6px; border:2px solid black;">
        <label>ПАРОЛЬ</label>
        <input type="password" name="password" required style="padding:6px; border:2px solid black;">
        <button type="submit" style="margin-top:10px;padding:8px;background:#bb6fd1;border:3px solid black;color:white;cursor:pointer;">ВОЙТИ</button>
        <p style="text-align:center;">────── или ──────</p>
        <button type="button" onclick="openRegister()" style="
padding:8px;
background:white;
border:3px solid black;
cursor:pointer;
">
СОЗДАТЬ АККАУНТ
</button>
         @if ($errors->any())
          <p style="color:red; text-align:center;">
            {{ $errors->first() }}
          </p>
        @endif
         </form>   
         
    </div>
</div>
    
</div>

<div id="registerModal" style="
position: fixed;
inset: 0;
background: rgba(0,0,0,0.6);
display: none;
align-items: center;
justify-content: center;
z-index: 9999;
">

  <div style="display:flex; flex-direction:column;">

    <div class="header_container" style="height: 48px; width:360px; background-color: #bd8ace; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; border: 3px solid black;">
        <img src="https://i.ibb.co/ym9ShXvM/49452cbe-86f3-4576-bc51-bd08e5dc0fc4.png" alt="" style="width:40px; grid-columns: 1; margin:3px 0px 0px 10px;">
        <h3 style=" font-family: 'Tiny5', sans-serif;  grid-columns: 2; margin: 9px 9px 0px 0px;">РЕГИСТРАЦИЯ</h3>
        <button class="close" onclick="closeRegister()" style=" grid-columns: 3; width:24px; height:24px; background-color: white; border: 3px solid black; font-size: 24px; font-weight: bold; margin: 9px 9px 0px 40px; padding: 10px; align-items: center; justify-content: center; display: flex;">&times;</button>
    </div>

     <div style="
      background:#fdf9ed;
      width:360px;
      padding:20px;
      border:3px solid black;
      font-family:'Tiny5',sans-serif;
    ">
      <form onsubmit="event.preventDefault(); submitRegister(this);"
            style="display:flex; flex-direction:column; gap:10px;">
        @csrf

        <label>НИКНЕЙМ</label>
        <input name="username" required
               style="padding:6px; border:2px solid black;">

        <label>EMAIL</label>
        <input type="email" name="email" required
               style="padding:6px; border:2px solid black;">

        <label>ПАРОЛЬ</label>
        <input type="password" name="password" required
               style="padding:6px; border:2px solid black;">

        <label>ПОВТОРИТЕ ПАРОЛЬ</label>
        <input type="password" name="password_confirmation" required
               style="padding:6px; border:2px solid black;">

        <label>КТО ВЫ?</label>

<div style="display:flex; gap:8px;">

  <div id="role-user"
       onclick="selectRole('user')"
       style="
        flex:1;
        border:3px solid black;
        padding:8px;
        text-align:center;
        cursor:pointer;
        background:#bb6fd1;
        color:white;
       ">
    ПОКУПАТЕЛЬ
    <input type="radio" name="role" value="user" checked style="display:none;">
  </div>

  <div id="role-artist"
       onclick="selectRole('artist')"
       style="
        flex:1;
        border:3px solid black;
        padding:8px;
        text-align:center;
        cursor:pointer;
        background:#fdf9ed;
        color:black;
       ">
    ХУДОЖНИК
    <input type="radio" name="role" value="artist" style="display:none;">
  </div>

</div>

        <button type="submit" style="
          margin-top:10px;
          padding:8px;
          background:#bb6fd1;
          border:3px solid black;
          color:white;
          cursor:pointer;
        ">
          СОЗДАТЬ АККАУНТ
        </button>

        <p style="text-align:center;">────── или ──────</p>

        <button type="button" onclick="switchToLogin()" style="
          padding:8px;
          background:white;
          border:3px solid black;
          cursor:pointer;
        ">
          ВОЙТИ
        </button>

        @if ($errors->any())
          <p style="color:red; text-align:center;">
            {{ $errors->first() }}
          </p>
        @endif

      </form>
    </div>

  </div>
</div>

<script>
function openRegister() {
  document.getElementById('loginModal').style.display = 'none';
  document.getElementById('registerModal').style.display = 'flex';
}

function closeRegister() {
  document.getElementById('registerModal').style.display = 'none';
}

function switchToLogin() {
  document.getElementById('registerModal').style.display = 'none';
  document.getElementById('loginModal').style.display = 'block';
}

function openModal() {
  document.getElementById('loginModal').style.display = 'block';
}

function closeModal() {
  document.getElementById('loginModal').style.display = 'none';
}

window.onclick = function(event) {
  const loginModal = document.getElementById('loginModal');
  const registerModal = document.getElementById('registerModal');

  if (event.target === loginModal) loginModal.style.display = 'none';
  if (event.target === registerModal) registerModal.style.display = 'none';
}

function selectRole(role) {
  const user = document.getElementById('role-user');
  const artist = document.getElementById('role-artist');

  if (role === 'user') {
    user.style.background = '#bb6fd1';
    user.style.color = 'white';
    artist.style.background = '#fdf9ed';
    artist.style.color = 'black';
    user.querySelector('input').checked = true;
  }

  if (role === 'artist') {
    artist.style.background = '#bb6fd1';
    artist.style.color = 'white';
    user.style.background = '#fdf9ed';
    user.style.color = 'black';
    artist.querySelector('input').checked = true;
  }
}


async function submitLogin(form) {
  try {
    await fetch('/login', {
      method: 'POST',
      body: new FormData(form),
      credentials: 'same-origin'
    });
  } finally {
    document.getElementById('loginModal').style.display = 'none';
    document.getElementById('registerModal').style.display = 'none';
    window.location.reload();
  }
}

async function submitRegister(form) {
  try {
    await fetch('/register', {
      method: 'POST',
      body: new FormData(form),
      credentials: 'same-origin'
    });
  } finally {
    document.getElementById('loginModal').style.display = 'none';
    document.getElementById('registerModal').style.display = 'none';
    window.location.reload();
  }
}
</script>