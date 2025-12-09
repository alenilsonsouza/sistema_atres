<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ env('APP_NAME') }}</title>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon/favicon.png') }}" type="image/x-icon">
</head>
<body>
    <div class="containerAllLogin">
        <div class="areaLogin">
            <div class="logo">
                <img src="{{ asset('assets/images/marca/logoSistema.webp') }}" alt="">
            </div>
            <h1>Área Restrita ATRES</h1>
            <x-errors />
            <x-flash flash="{{ $flash }}"/>
            
            <form action="{{ route("auth") }}" method="post">
                @csrf
                <label for="login">Nome de Usuário ou E-mail:</label>
                <input type="text" id="login" name="login" placeholder="Digite o seu e-mail" required autofocus value="{{old('login')}}">

                <label for="password">Senha:</label>
                <input type="password" id="password" name="password" placeholder="Digite sua senha" required>

                <button type="submit">Entrar</button>

            </form>
        </div>
    </div>
</body>
</html>