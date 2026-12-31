<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <title>Clientes</title>
    <link rel="stylesheet" href="/css/app.css">
</head>

<body>
    <h1>Lista de Clientes</h1>
    <p><a href="/clientes/criar">+ Novo Cliente</a></p>
    <p><a href="/clientes/exportar">Exportar para Excel</a></p>

    <form class="form-sair" method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Sair</button>
    </form>

    <div class="pesquisa">
        <input type="text" id="pesquisa" placeholder="Pesquisar por nome, email ou telefone...">
    </div>

    <table id="tabela-clientes">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Telefone</th>
            <th>Ações</th>
        </tr>
        @foreach($clientes as $cliente)
        <tr class="linha-cliente">
            <td>{{ $cliente->id }}</td>
            <td>{{ $cliente->nome }}</td>
            <td>{{ $cliente->email }}</td>
            <td>{{ $cliente->telefone }}</td>
            <td>
                <a href="/clientes/{{ $cliente->id }}/editar">Editar</a>
                @if(auth()->user()->role === 'admin')
                <form class="form-apagar" method="POST" action="/clientes/{{ $cliente->id }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Apagar</button>
                </form>
                @endif
            </td>
        </tr>
        @endforeach
    </table>

    <script src="/js/app.js"></script>
</body>

</html>