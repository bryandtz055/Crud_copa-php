<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Elenco da Seleção</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: auto;
        }

        h1 {
            text-align: center;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        input {
            width: 100%;
            padding: 8px;
            margin-top: 5px;
            margin-bottom: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .btn {
            padding: 10px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
        }

        .btn-add {
            background: #28a745;
            width: 100%;
        }

        .btn-back {
            background: #6c757d;
            text-decoration: none;
            display: inline-block;
            margin-top: 10px;
            padding: 8px 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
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
    </style>
</head>

<body>

<div class="container">

    <h1>⚽ Elenco da Seleção</h1>

    
    <div class="card">
        <h2>➕ Adicionar Jogador</h2>

        <form method="POST" action="index.php?action=salvarJogador">
            <input type="hidden" name="selecao_id" value="<?= $_GET['id'] ?>">

            <label>Nome:</label>
            <input type="text" name="nome" required>

            <label>Posição:</label>
            <input type="text" name="posicao" required>

            <label>Número:</label>
            <input type="number" name="numero" required>

            <button class="btn btn-add" type="submit">Adicionar Jogador</button>
        </form>
    </div>

    
    <table>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Posição</th>
                <th>Número</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($jogadores)): ?>
                <?php foreach($jogadores as $j): ?>
                    <tr>
                        <td><?= htmlspecialchars($j['nome']) ?></td>
                        <td><?= htmlspecialchars($j['posicao']) ?></td>
                        <td>#<?= $j['numero'] ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="3">Nenhum jogador cadastrado</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <a class="btn btn-back" href="index.php">⬅ Voltar</a>

</div>

</body>
</html>