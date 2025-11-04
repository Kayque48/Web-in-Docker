<?php

require_once __DIR__ . '/config/dbConnect.php';



// Buscar carros do banco de dados
$sql = "SELECT * FROM carros";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de Compras de Carros</title>
    <link rel="stylesheet" href="../public/css/style.css">
</head>
<body>
    <div class="container">
        <h1>Registro de Compras de Carros</h1>
        
        <div class="form-container">
            <h2>Adicionar Novo Carro</h2>
            <form id="formCarro" action="processa_carro.php" method="POST">
                <div class="form-group">
                    <label for="marca">Marca:</label>
                    <input type="text" id="marca" name="marca" required>
                </div>
                
                <div class="form-group">
                    <label for="modelo">Modelo:</label>
                    <input type="text" id="modelo" name="modelo" required>
                </div>
                
                <div class="form-group">
                    <label for="ano">Ano:</label>
                    <input type="number" id="ano" name="ano" min="1900" max="2030" required>
                </div>
                
                <div class="form-group">
                    <label for="cor">Cor:</label>
                    <input type="text" id="cor" name="cor" required>
                </div>
                
                <div class="form-group">
                    <label for="preco">Preço (R$):</label>
                    <input type="number" id="preco" name="preco" step="0.01" min="0" required>
                </div>
                
                <div class="form-group">
                    <label for="data_compra">Data da Compra:</label>
                    <input type="date" id="data_compra" name="data_compra" required>
                </div>
                
                <div class="form-group">
                    <label for="observacoes">Observações:</label>
                    <textarea id="observacoes" name="observacoes" rows="4"></textarea>
                </div>
                
                <button type="submit" class="btn-primary">Registrar Carro</button>
            </form>
        </div>
        
        <div class="carros-container">
            <h2>Carros Registrados</h2>
            
            <?php if (mysqli_num_rows($result) > 0): ?>
                <div class="carros-grid">
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <div class="carro-card">
                            <div class="carro-info">
                                <h3><?php echo $row['marca'] . ' ' . $row['modelo']; ?></h3>
                                <p><strong>Ano:</strong> <?php echo $row['ano']; ?></p>
                                <p><strong>Cor:</strong> <?php echo $row['cor']; ?></p>
                                <p><strong>Preço:</strong> R$ <?php echo number_format($row['preco'], 2, ',', '.'); ?></p>
                                <p><strong>Data da Compra:</strong> <?php echo date('d/m/Y', strtotime($row['data_compra'])); ?></p>
                                <?php if (!empty($row['observacoes'])): ?>
                                    <p><strong>Observações:</strong> <?php echo $row['observacoes']; ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="carro-actions">
                                <a href="processa_carro.php?excluir=<?php echo $row['id']; ?>" class="btn-danger" onclick="return confirm('Tem certeza que deseja excluir este carro?')">Excluir</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p class="no-cars">Nenhum carro registrado ainda.</p>
            <?php endif; ?>
        </div>
    </div>
    
    <script src="js/script.js"></script>
</body>
</html>

<?php
mysqli_close($conn);
?>