<?php
require_once "config.php";
include "cabecalho.php";

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = ?");
$stmt->execute([$id]);
$cliente = $stmt->fetch();

if (!$cliente) {
    die("Cliente não encontrado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("DELETE FROM clientes WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: clientes.php');
    exit;
}
?>

<h2>Confirmar Exclusão</h2>
<p style="color: darkred;">Tem certeza de que deseja excluir permanentemente este cliente?</p>

<p><strong>Nome:</strong> <?php echo htmlspecialchars($cliente['nome']); ?></p>
<p><strong>CPF:</strong> <?php echo htmlspecialchars($cliente['cpf']); ?></p>
<p><strong>E-mail:</strong> <?php echo htmlspecialchars($cliente['email']); ?></p>

<form action="" method="POST">
    <button type="submit" style="background-color: red; color: white; border: none; padding: 10px 20px; cursor: pointer;">
        Sim, Excluir
    </button>
    <a href="clientes.php" style="margin-left: 15px;">Cancelar</a>
</form>

</body>
</html>

