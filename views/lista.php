<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seleções da Copa</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 20px;
        }

        h1 {
            color: #333;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .dashboard {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .dashboard h2 {
            margin-top: 0;
        }

        .btn {
            display: inline-block;
            padding: 6px 10px;
            text-decoration: none;
            border-radius: 5px;
            color: white;
            font-size: 14px;
        }

        .btn-add { background: #28a745; }
        .btn-edit { background: #007bff; }
        .btn-delete { background: #dc3545; }
        .btn-view { background: #6c757d; }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 10px;
            text-align: center;
        }

        th {
            background: #343a40;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        .actions a {
            margin: 0 3px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>🌍 Seleções da Copa</h1>

    
    <div class="dashboard">
        <h2>📊 Dashboard</h2>

        <p><strong>Total de seleções:</strong> <?= $totalSelecoes['total'] ?></p>
        <p><strong>Total de títulos:</strong> <?= $totalTitulos['total'] ?></p>

        <h3>Seleções por Grupo:</h3>
        <?php foreach ($grupos as $g): ?>
            <p>Grupo <?= htmlspecialchars($g['grupo']) ?>: <?= $g['total'] ?></p>
        <?php endforeach; ?>
    </div>

    <a class="btn btn-add" href="index.php?action=criar">+ Nova Seleção</a>

    <br><br>

    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Grupo</th>
                <th>Títulos</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($selecoes as $selecao): ?>
                <tr>
                    <td><?= htmlspecialchars($selecao['nome']) ?></td>
                    <td><?= htmlspecialchars($selecao['grupo']) ?></td>
                    <td><?= htmlspecialchars($selecao['titulos']) ?></td>
                    <td class="actions">
                        <a class="btn btn-edit" href="index.php?action=editar&id=<?= $selecao['id'] ?>">Editar</a>
                        <a class="btn btn-delete" href="index.php?action=deletar&id=<?= $selecao['id'] ?>" onclick="return confirm('Tem certeza?')">Excluir</a>
                        <a class="btn btn-view" href="index.php?action=verElenco&id=<?= $selecao['id'] ?>">Elenco</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

</div>

</body>
</html>