<?php
/**
 * Projeto de aplicação CRUD utilizando PDO - Sistema Academia
 */
$mensagem = "";
$tipoMensagem = "";

// Verificar se foram enviados dados via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (isset($_POST["id"]) && $_POST["id"] != null) ? $_POST["id"] : "";
    $nome = (isset($_POST["nome"]) && $_POST["nome"] != null) ? $_POST["nome"] : "";
    $idade = (isset($_POST["idade"]) && $_POST["idade"] != null) ? $_POST["idade"] : NULL;
    $peso = (isset($_POST["peso"]) && $_POST["peso"] != null) ? str_replace(',', '.', $_POST["peso"]) : NULL;
    $altura = (isset($_POST["altura"]) && $_POST["altura"] != null) ? str_replace(',', '.', $_POST["altura"]) : NULL;
    $objetivo = (isset($_POST["objetivo"]) && $_POST["objetivo"] != null) ? $_POST["objetivo"] : "";
} else if (!isset($id)) {
    $id = (isset($_GET["id"]) && $_GET["id"] != null) ? $_GET["id"] : "";
    $nome = NULL;
    $idade = NULL;
    $peso = NULL;
    $altura = NULL;
    $objetivo = NULL;
}

// Cria a conexão com o banco de dados
try {
    $conexao = new PDO("mysql:host=localhost;dbname=crud", "root", "");
    $conexao->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexao->exec("set names utf8");
} catch (PDOException $erro) {
    $mensagem = "Erro na conexão: " . $erro->getMessage();
    $tipoMensagem = "erro";
}

// Bloco If que Salva os dados no Banco - atua como Create e Update
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "save" && $nome != "") {
    try {
        if ($id != "") {
            $stmt = $conexao->prepare("UPDATE Academia SET Nome=?, idade=?, peso=?, altura=?, Objetivo=? WHERE id = ?");
            $stmt->bindParam(6, $id);
        } else {
            $stmt = $conexao->prepare("INSERT INTO Academia (Nome, idade, peso, altura, Objetivo) VALUES (?, ?, ?, ?, ?)");
        }
        $stmt->bindParam(1, $nome);
        $stmt->bindParam(2, $idade);
        $stmt->bindParam(3, $peso);
        $stmt->bindParam(4, $altura);
        $stmt->bindParam(5, $objetivo);

        if ($stmt->execute()) {
            $mensagem = ($id != "") ? "Dados atualizados com sucesso!" : "Aluno cadastrado com sucesso!";
            $tipoMensagem = "sucesso";
            $id = $nome = $idade = $peso = $altura = $objetivo = null;
        }
    } catch (PDOException $erro) {
        $mensagem = "Erro: " . $erro->getMessage();
        $tipoMensagem = "erro";
    }
}

// Bloco if que recupera as informações no formulário, etapa utilizada pelo Update
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "upd" && $id != "") {
    try {
        $stmt = $conexao->prepare("SELECT * FROM Academia WHERE id = ?");
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            $rs = $stmt->fetch(PDO::FETCH_OBJ);
            if ($rs) {
                $id = $rs->id;
                $nome = $rs->Nome;
                $idade = $rs->idade;
                $peso = $rs->peso;
                $altura = $rs->altura;
                $objetivo = $rs->Objetivo;
            }
        }
    } catch (PDOException $erro) {
        $mensagem = "Erro: " . $erro->getMessage();
        $tipoMensagem = "erro";
    }
}

// Bloco if utilizado pela etapa Delete
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "del" && $id != "") {
    try {
        $stmt = $conexao->prepare("DELETE FROM Academia WHERE id = ?");
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            $mensagem = "Registro excluído com êxito!";
            $tipoMensagem = "sucesso";
            $id = null;
        }
    } catch (PDOException $erro) {
        $mensagem = "Erro: " . $erro->getMessage();
        $tipoMensagem = "erro";
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema CRUD - Academia</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f0f2f5;
            color: #1f2937;
            padding: 30px 15px;
        }

        .container {
            max-width: 1100px;
            margin: 0 auto;
        }

        header {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            color: #ffffff;
            padding: 25px 30px;
            border-radius: 12px;
            margin-bottom: 25px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        header h1 {
            font-size: 1.6rem;
            font-weight: 600;
        }

        header span {
            background-color: #2563eb;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .alerta {
            padding: 14px 18px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }

        .alerta.sucesso {
            background-color: #dcfce7;
            color: #166534;
            border: 1px solid #86efac;
        }

        .alerta.erro {
            background-color: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .card {
            background: #ffffff;
            border-radius: 12px;
            padding: 25px 30px;
            margin-bottom: 25px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.06);
        }

        .card h2 {
            font-size: 1.15rem;
            margin-bottom: 18px;
            color: #334155;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }

        .campo {
            display: flex;
            flex-direction: column;
        }

        .campo.grande {
            grid-column: span 2;
        }

        .campo label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #475569;
            margin-bottom: 6px;
        }

        .campo input {
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .campo input:focus {
            outline: none;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .botoes {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: background-color 0.2s, transform 0.1s;
        }

        .btn:active {
            transform: scale(0.98);
        }

        .btn-salvar {
            background-color: #2563eb;
            color: #ffffff;
        }

        .btn-salvar:hover {
            background-color: #1d4ed8;
        }

        .btn-novo {
            background-color: #e2e8f0;
            color: #334155;
        }

        .btn-novo:hover {
            background-color: #cbd5e1;
        }

        .tabela-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        thead {
            background-color: #f8fafc;
            border-bottom: 2px solid #e2e8f0;
        }

        th {
            padding: 14px 12px;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #64748b;
        }

        td {
            padding: 14px 12px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 0.95rem;
        }

        tbody tr:hover {
            background-color: #f8fafc;
        }

        .centro {
            text-align: center;
        }

        .badge-imc {
            background-color: #e0f2fe;
            color: #0369a1;
            padding: 4px 10px;
            border-radius: 12px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .acoes {
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .btn-editar, .btn-excluir {
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            transition: opacity 0.2s;
        }

        .btn-editar {
            background-color: #fef3c7;
            color: #b45309;
        }

        .btn-excluir {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .btn-editar:hover, .btn-excluir:hover {
            opacity: 0.8;
        }

        @media (max-width: 600px) {
            .campo.grande {
                grid-column: span 1;
            }
            header {
                flex-direction: column;
                gap: 10px;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        
    <header>
            <h1>Sistema de Gestão - Academia</h1>
            <span>PHP + PDO + MySQL</span>
        </header>

        <?php if ($mensagem != ""): ?>
            <div class="alerta <?= $tipoMensagem ?>">
                <?= htmlspecialchars($mensagem) ?>
            </div>
        <?php endif; ?>
<div class="card">
            <h2><?= ($id != "") ? "Editar Aluno" : "Cadastrar Novo Aluno" ?></h2>
            <form action="?act=save" method="POST" name="form1">
                <input type="hidden" name="id" value="<?= htmlspecialchars((string)$id) ?>" />
                <div class="form-grid">
                    <div class="campo grande">
                        <label for="nome">Nome Completo</label>
                        <input type="text" id="nome" name="nome" placeholder="Ex: Ana Silva" required value="<?= htmlspecialchars((string)$nome) ?>" />
                    </div>

                    <div class="campo">
                        <label for="idade">Idade</label>
                        <input type="number" id="idade" name="idade" placeholder="Ex: 28" value="<?= htmlspecialchars((string)$idade) ?>" />
                    </div>

                    <div class="campo">
                        <label for="peso">Peso (kg)</label>
                        <input type="text" id="peso" name="peso" placeholder="Ex: 75.5" value="<?= htmlspecialchars((string)$peso) ?>" />
                    </div>

                    <div class="campo">
                        <label for="altura">Altura (m)</label>
                        <input type="text" id="altura" name="altura" placeholder="Ex: 1.75" value="<?= htmlspecialchars((string)$altura) ?>" />
                    </div>

                    <div class="campo">
                        <label for="objetivo">Objetivo</label>
                        <input type="text" id="objetivo" name="objetivo" placeholder="Ex: Hipertrofia, Emagrecimento..." value="<?= htmlspecialchars((string)$objetivo) ?>" />
                    </div>
                </div>

                <div class="botoes">
                    <button type="submit" class="btn btn-salvar">Salvar Cadastro</button>
                    <a href="index.php" class="btn btn-novo">Limpar / Novo</a>
                </div>
            </form>
        </div>

        <div class="card">
            <h2>Alunos Cadastrados</h2>
            <div class="tabela-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th class="centro">Idade</th>
                            <th class="centro">Peso (kg)</th>
                            <th class="centro">Altura (m)</th>
                            <th class="centro">IMC</th>
                            <th>Objetivo</th>
                            <th class="centro">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        try {
                            if (isset($conexao)) {
                                $stmt = $conexao->prepare("SELECT id, Nome, idade, peso, altura, ROUND(peso / NULLIF(altura * altura, 0), 2) AS IMC, Objetivo FROM Academia");
                                if ($stmt->execute()) {
                                    while ($rs = $stmt->fetch(PDO::FETCH_OBJ)) {
                                        echo "<tr>";
                                        echo "<td><strong>" . htmlspecialchars($rs->Nome) . "</strong></td>";
                                        echo "<td class='centro'>" . htmlspecialchars((string)$rs->idade) . "</td>";
                                        echo "<td class='centro'>" . htmlspecialchars((string)$rs->peso) . "</td>";
                                        echo "<td class='centro'>" . htmlspecialchars((string)$rs->altura) . "</td>";
                                        echo "<td class='centro'><span class='badge-imc'>" . ($rs->IMC ?? '-') . "</span></td>";
                                        echo "<td>" . htmlspecialchars((string)$rs->Objetivo) . "</td>";
                                        echo "<td class='acoes'>
                                                <a href='?act=upd&id={$rs->id}' class='btn-editar'>Alterar</a>
                                                <a href='?act=del&id={$rs->id}' class='btn-excluir' onclick=\"return confirm('Deseja realmente excluir este aluno?')\">Excluir</a>
                                              </td>";
                                        echo "</tr>";
                                    }
                                }
                            }
                        } catch (PDOException $erro) {
                            echo "<tr><td colspan='7'>Erro: " . htmlspecialchars($erro->getMessage()) . "</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>