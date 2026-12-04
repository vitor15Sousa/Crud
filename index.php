<?php
/**
 * Projeto de aplicação CRUD utilizando PDO - Sistema Academia
 */
 
// Verificar se foram enviados dados via POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = (isset($_POST["id"]) && $_POST["id"] != null) ? $_POST["id"] : "";
    $nome = (isset($_POST["nome"]) && $_POST["nome"] != null) ? $_POST["nome"] : "";
    $idade = (isset($_POST["idade"]) && $_POST["idade"] != null) ? $_POST["idade"] : NULL;
    $peso = (isset($_POST["peso"]) && $_POST["peso"] != null) ? str_replace(',', '.', $_POST["peso"]) : NULL;
    $altura = (isset($_POST["altura"]) && $_POST["altura"] != null) ? str_replace(',', '.', $_POST["altura"]) : NULL;
    $objetivo = (isset($_POST["objetivo"]) && $_POST["objetivo"] != null) ? $_POST["objetivo"] : "";
} else if (!isset($id)) {
    // Se não foi setado nenhum valor para variável $id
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
    echo "Erro na conexão: " . $erro->getMessage();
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
            if ($stmt->rowCount() > 0) {
                echo "Dados cadastrados com sucesso!";
                $id = null;
                $nome = null;
                $idade = null;
                $peso = null;
                $altura = null;
                $objetivo = null;
            } else {
                echo "Erro ao tentar efetivar cadastro";
            }
        } else {
            throw new PDOException("Erro: Não foi possível executar a declaração sql");
        }
    } catch (PDOException $erro) {
        echo "Erro: " . $erro->getMessage();
    }
}
 
// Bloco if que recupera as informações no formulário, etapa utilizada pelo Update
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "upd" && $id != "") {
    try {
        $stmt = $conexao->prepare("SELECT * FROM Academia WHERE id = ?");
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            $rs = $stmt->fetch(PDO::FETCH_OBJ);
            $id = $rs->id;
            $nome = $rs->Nome;
            $idade = $rs->idade;
            $peso = $rs->peso;
            $altura = $rs->altura;
            $objetivo = $rs->Objetivo;
        } else {
            throw new PDOException("Erro: Não foi possível executar a declaração sql");
        }
    } catch (PDOException $erro) {
        echo "Erro: " . $erro->getMessage();
    }
}
 
// Bloco if utilizado pela etapa Delete
if (isset($_REQUEST["act"]) && $_REQUEST["act"] == "del" && $id != "") {
    try {
        $stmt = $conexao->prepare("DELETE FROM Academia WHERE id = ?");
        $stmt->bindParam(1, $id, PDO::PARAM_INT);
        if ($stmt->execute()) {
            echo "Registro foi excluído com êxito";
            $id = null;
        } else {
            throw new PDOException("Erro: Não foi possível executar a declaração sql");
        }
    } catch (PDOException $erro) {
        echo "Erro: " . $erro->getMessage();
    }
}
?>
<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Sistema CRUD - Academia</title>
    </head>
    <body>
        <center>
            <table border="" width="1200px">
                <tr>
                    <td>
                        <form action="?act=save" method="POST" name="form1">
                            <h1>Cadastro de Alunos - Academia</h1>
                            <hr>
                            <input type="hidden" name="id" <?php
                            if (isset($id) && ($id != null || $id != "")) {
                                echo "value=\"{$id}\"";
                            }
                            ?> />

                            Nome:
                            <input type="text" name="nome" required <?php
                            if (isset($nome) && ($nome != null || $nome != "")) {
                                echo "value=\"{$nome}\"";
                            }
                            ?> />

                            Idade:
                            <input type="number" name="idade" style="width: 60px;" <?php
                            if (isset($idade) && ($idade != null || $idade != "")) {
                                echo "value=\"{$idade}\"";
                            }
                            ?> />

                            Peso (kg):
                            <input type="text" name="peso" placeholder="Ex: 75.5" style="width: 80px;" <?php
                            if (isset($peso) && ($peso != null || $peso != "")) {
                                echo "value=\"{$peso}\"";
                            }
                            ?> />

                            Altura (m):
                            <input type="text" name="altura" placeholder="Ex: 1.75" style="width: 80px;" <?php
                            if (isset($altura) && ($altura != null || $altura != "")) {
                                echo "value=\"{$altura}\"";
                            }
                            ?> />

                            Objetivo:
                            <input type="text" name="objetivo" <?php
                            if (isset($objetivo) && ($objetivo != null || $objetivo != "")) {
                                echo "value=\"{$objetivo}\"";
                            }
                            ?> />

                            <input type="submit" value="Salvar" />
                            <input type="reset" value="Novo" />
                            <hr>
                        </form>
                    </td>
                </tr>
            </table>

            <table border="1" width="1200px">
                <tr>
                    <th>Nome</th>
                    <th>Idade</th>
                    <th>Peso (kg)</th>
                    <th>Altura (m)</th>
                    <th>IMC</th>
                    <th>Objetivo</th>
                    <th>Ações</th>
                </tr>
                <?php
                // Bloco que realiza o papel do Read - recupera os dados e apresenta na tela
                try {
                    if (isset($conexao)) {
                        $stmt = $conexao->prepare("SELECT id, Nome, idade, peso, altura, ROUND(peso / (altura * altura), 2) AS IMC, Objetivo FROM Academia");
                        if ($stmt->execute()) {
                            while ($rs = $stmt->fetch(PDO::FETCH_OBJ)) {
                                echo "<tr>";
                                echo "<td>" . $rs->Nome . "</td>"
                                   . "<td><center>" . $rs->idade . "</center></td>"
                                   . "<td><center>" . $rs->peso . "</center></td>"
                                   . "<td><center>" . $rs->altura . "</center></td>"
                                   . "<td><center>" . $rs->IMC . "</center></td>"
                                   . "<td>" . $rs->Objetivo . "</td>"
                                   . "<td><center><a href=\"?act=upd&id=" . $rs->id . "\">[Alterar]</a>"
                                   . "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;"
                                   . "<a href=\"?act=del&id=" . $rs->id . "\">[Excluir]</a></center></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "Erro: Não foi possível recuperar os dados do banco de dados";
                        }
                    }
                } catch (PDOException $erro) {
                    echo "Erro: " . $erro->getMessage();
                }
                ?>
            </table>
        </center>
    </body>
</html>