<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Novo Cliente</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>
    <h1>Novo Cliente</h1>

    @if($errors->any())
    <div style="max-width:500px;margin:0 auto 20px;background:#fdecea;color:#96281b;padding:15px;border-radius:8px;">
        @foreach($errors->all() as $erro)
        <p style="margin:0 0 5px;">{{ $erro }}</p>
        @endforeach
    </div>
    @endif

    <form method="POST" action="/clientes">
        @csrf

        <label>Nome</label>
        <input type="text" name="nome" value="{{ old('nome') }}">

        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}">

        <label>Telefone</label>
        <input type="text" name="telefone" value="{{ old('telefone') }}">

        <button type="submit">Guardar</button>
        <a href="/clientes" style="margin-left:15px;">Voltar</a>
    </form>
</body>

</html>