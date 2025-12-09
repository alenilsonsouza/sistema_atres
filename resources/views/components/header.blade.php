<figure class="logo">
    <img src="{{ asset('assets/images/marca/logoSistema.webp') }}" alt="">
</figure>
<div class="userInfo">Olá {{ Illuminate\Support\Facades\Auth::user()->name }} - {{ date('d/m/Y') }}</div>
<div class="menuUser">
    <a href="{{ route('perfil.edit') }}" class="{{ $page == 'perfil' ? 'active' : '' }}">👤 Meu Perfil</a>
    
</div>
<div class="menu-burguerMobile">
    <div></div>
    <div></div>
    <div></div>
</div>
<div class="menuUser-mobile">
    <a href="{{ route('perfil.edit') }}" class="{{ $page == 'perfil' ? 'active' : '' }}">👤 Meu Perfil</a>
    
</div>
