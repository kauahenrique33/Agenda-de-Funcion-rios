<?php
// Arquivo: index.php
require_once 'db.php'; 

try {
    $sql = "SELECT id, nome, telefone, email, cargo, turno FROM funcionarios ORDER BY criado_em DESC";
    $consulta = $conexao->query($sql);
    $funcionarios = $consulta->fetchAll();
} catch (PDOException $e) {
    die("Erro ao listar funcionários: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda de Funcionários | Listagem</title>
    
    <style>
        :root {
            --primary-color: #f8f9fa;
            --primary-hover: #e9ecef;
            --accent-color: #2ecc71;    /* Verde para ações positivas (Salvar) */
            --danger-color: #e74c3c;    /* Vermelho para ações de risco (Voltar/Excluir) */
            --text-color-dark: #2c3e50; 
            --text-color-light: #ecf0f1; 
            --dark-blue: #0d47a1;
            --medium-blue: #1565C0;
            --light-blue: #1976D2;
            --table-header: #1565C0;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            /* DEGRADÊ AZUL ESCURO */
            background: linear-gradient(135deg, #81d4fa 0%, var(--dark-blue) 100%); 
            min-height: 100vh;
            display: flex;
            flex-direction: column; 
            align-items: center; 
            color: var(--text-color-light); 
        }

        .container {
            width: 90%;
            max-width: 1100px; 
            background-color: white;
            padding: 30px;
            margin: 30px 0;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5); 
            color: var(--text-color-dark); 
        }

        h1 {
            color: var(--light-blue); 
            border-bottom: 3px solid #BBDEFB;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        /* Botão Cadastrar */
        .btn {
            display: inline-block;
            padding: 10px 15px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s ease, transform 0.1s;
        }
        .btn:active {
            transform: scale(0.98);
        }
        .btn-primary {
            background-color: var(--dark-blue); 
            color: white;
        }
        .btn-primary:hover {
            background-color: var(--medium-blue);
        }

        /* Tabela */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.15);
        }
        th, td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }
        th {
            background-color: var(--table-header); 
            color: white;
            text-transform: uppercase;
            font-size: 0.9em;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #e3f2fd; 
        }

        /* Ações */
        .acoes a {
            color: var(--dark-blue); 
            text-decoration: none;
            margin-right: 15px;
            font-size: 0.9em;
        }
        .acoes a:hover {
            text-decoration: underline;
        }
        .vazio {
            text-align: center;
            font-style: italic;
            color: #666;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Agenda de Funcionários</h1>
        
        <p><a href="criar.php" class="btn btn-primary">Cadastrar novo</a></p>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Telefone</th>
                    <th>E-mail</th>
                    <th>Cargo</th>
                    <th>Turno</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($funcionarios) > 0): ?>
                    <?php foreach ($funcionarios as $funcionario): ?>
                        <tr>
                            <td><?= htmlspecialchars($funcionario['id']) ?></td>
                            <td><?= htmlspecialchars($funcionario['nome']) ?></td>
                            <td><?= htmlspecialchars($funcionario['telefone']) ?></td>
                            <td><?= htmlspecialchars($funcionario['email']) ?></td>
                            <td><?= htmlspecialchars($funcionario['cargo']) ?></td>
                            <td><?= htmlspecialchars($funcionario['turno']) ?></td>
                            <td class="acoes">
                                <a href="editar.php?id=<?= $funcionario['id'] ?>">Editar</a>
                                <a href="excluir.php?id=<?= $funcionario['id'] ?>" 
                                   onclick="return confirm('Tem certeza que deseja excluir este funcionário?');">
                                    Excluir
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="vazio">Nenhum funcionário cadastrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>