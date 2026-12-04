<?php
$servidor = "localhost";
$usuario = "root";
$senha = "";
$banco = "ludoutech";

$conn = new mysqli($servidor, $usuario, $senha, $banco);

if ($conn->connect_error) {
    die("Falha na conexão com o banco: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];
    $empresa = $_POST['empresa'];
    $id_servico = $_POST['id_servico'];
    $data_hoje = date('Y-m-d');

    $sql_cliente = "INSERT INTO cliente (nome, telefone, email, empresa) VALUES (?, ?, ?, ?)";
    $stmt_cliente = $conn->prepare($sql_cliente);
    $stmt_cliente->bind_param("ssss", $nome, $telefone, $email, $empresa);

    if ($stmt_cliente->execute()) {
        $id_cliente_gerado = $conn->insert_id;

        $sql_solicitacao = "INSERT INTO solicitacao_orcamento (id_cliente, id_servico, data_solicitacao) VALUES (?, ?, ?)";
        $stmt_solicitacao = $conn->prepare($sql_solicitacao);
        $stmt_solicitacao->bind_param("iis", $id_cliente_gerado, $id_servico, $data_hoje);

        if ($stmt_solicitacao->execute()) {
            echo "<script>
                    alert('Orçamento solicitado com sucesso!');
                    window.location.href = 'index.html';
                  </script>";
        } else {
            echo "Erro ao registrar solicitação: " . $stmt_solicitacao->error;
        }
        $stmt_solicitacao->close();
    } else {
        echo "Erro ao cadastrar cliente: " . $stmt_cliente->error;
    }

    $stmt_cliente->close();
}

$conn->close();
?>