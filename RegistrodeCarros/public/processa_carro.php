<?php
include 'conexao.php';

// Processar exclusão
if (isset($_GET['excluir'])) {
    $id = $_GET['excluir'];
    
    $sql = "DELETE FROM carros WHERE id = $id";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?msg=Carro excluído com sucesso");
    } else {
        header("Location: index.php?erro=Erro ao excluir carro");
    }
    exit();
}

// Processar inserção
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $ano = $_POST['ano'];
    $cor = $_POST['cor'];
    $preco = $_POST['preco'];
    $data_compra = $_POST['data_compra'];
    $observacoes = $_POST['observacoes'];
    
    $sql = "INSERT INTO carros (marca, modelo, ano, cor, preco, data_compra, observacoes) 
            VALUES ('$marca', '$modelo', '$ano', '$cor', '$preco', '$data_compra', '$observacoes')";
    
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?msg=Carro registrado com sucesso");
    } else {
        header("Location: index.php?erro=Erro ao registrar carro");
    }
}

mysqli_close($conn);
?>