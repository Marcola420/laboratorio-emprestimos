<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Painel de Empréstimos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">

    <h1 class="mb-4">Painel de Equipamentos</h1>

    <!-- Formulário para adicionar equipamento -->
    <div class="card mb-4 p-3">
        <form method="POST" action="/equipamentos">
            @csrf
            <div class="row g-2">
                <div class="col">
                    <input name="nome" placeholder="Nome do equipamento" class="form-control" required>
                </div>
                <div class="col">
                    <input name="descricao" placeholder="Descrição" class="form-control" required>
                </div>
                <div class="col">
                    <button type="submit" class="btn btn-success">Adicionar</button>
                </div>
            </div>
        </form>
    </div>

    <!-- Tabela de equipamentos -->
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Nome</th>
            <th>Descrição</th>
            <th>Status</th>
            <th>Ações</th>
        </tr>
        </thead>
        <tbody>
        @foreach($equipamentos as $e)
            <tr>
                <td>{{ $e->nome }}</td>
                <td>{{ $e->descricao }}</td>
                <td>{{ $e->status }}</td>
                <td>
                    @if($e->status == 'Disponível')
                        <!-- Formulário para emprestar -->
                        <form method="POST" action="/emprestar/{{ $e->id }}" class="d-inline">
                            @csrf
                            <input name="nome" placeholder="Requerente" class="form-control mb-1" required>
                            <button class="btn btn-primary btn-sm">Emprestar</button>
                        </form>

                        <!-- Link para excluir -->
                        <a href="/excluir/{{ $e->id }}" class="btn btn-danger btn-sm"
                           onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</a>
                    @else
                        <!-- Link para devolver -->
                        <a href="/devolver/{{ $e->id }}" class="btn btn-warning btn-sm">Devolver</a>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <a href="{{ route('logout') }}"
       onclick="event.preventDefault();document.getElementById('logout-form').submit();"
       class="btn btn-secondary mt-3">Sair</a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>

</div>
</body>
</html>