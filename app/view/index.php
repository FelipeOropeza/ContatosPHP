<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">
</head>

<body>
    <div class="container mt-5">

        <h1 class="mb-4">Agenda de Contatos</h1>

        <!-- Formulário -->
        <div class="card mb-4">
            <div class="card-header">
                Cadastrar Contato
            </div>
            <div class="card-body">
                <form action="/contatos" method="post">
                    <div class="mb-3">
                        <label class="form-label">Nome</label>
                        <input type="text" class="form-control" placeholder="Digite o nome" name="nome">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" placeholder="Digite o email" name="email">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Telefone</label>
                        <input type="text" class="form-control" placeholder="Digite o telefone" name="telefone">
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Salvar
                    </button>
                </form>
            </div>
        </div>

        <!-- Tabela -->
        <div class="card">
            <div class="card-header">
                Lista de Contatos
            </div>
            <div class="card-body p-0">
                <table class="table table-striped mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nome</th>
                            <th>Email</th>
                            <th>Telefone</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($contatos)): ?>
                            <tr>
                                <td colspan="4" class="text-center">Nenhum contato encontrado.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($contatos as $contact): ?>
                                <tr>
                                    <td><?= $contact->getId() ?></td>
                                    <td><?= htmlspecialchars($contact->getNome()) ?></td>
                                    <td><?= htmlspecialchars($contact->getEmail()) ?></td>
                                    <td><?= htmlspecialchars($contact->getTelefone()) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous"></script>
</body>

</html>
