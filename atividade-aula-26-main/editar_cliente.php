<?php
require_once "config.php";
include "cabecalho.php";

$id = (int)($_GET['id'] ?? 0);
$erro = "";

$stmt = $pdo->prepare("SELECT * FROM clientes WHERE id = ?");
$stmt->execute([$id]);
$cliente = $stmt->fetch();

if (!$cliente) {
    die("Cliente não encontrado.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome     = trim($_POST['nome'] ?? '');
    $cpf      = trim($_POST['cpf'] ?? '');
    $email    = trim($_POST['email'] ?? '');
    $telefone = trim($_POST['telefone'] ?? '');
    $endereco = trim($_POST['endereco'] ?? '');

    if (empty($nome) || empty($cpf) || empty($email)) {
        $erro = "Os campos Nome, CPF e E-mail são obrigatórios.";
    } elseif (strlen($cpf) !== 14) {
        $erro = "O CPF deve conter exatamente 14 caracteres (Ex: 000.000.000-00).";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE clientes SET nome = ?, cpf = ?, email = ?, telefone = ?, endereco = ? WHERE id = ?");
            $stmt->execute([$nome, $cpf, $email, $telefone, $endereco, $id]);
            header('Location: clientes.php');
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                $erro = "Erro: Este CPF já está cadastrado.";
            } else {
                $erro = "Erro no banco: " . $e->getMessage();
            }
        }
    }
}
?>

<h2>Editar Cliente</h2>

<?php if (!empty($erro)): ?>
    <p style="color: red;"> <?php echo $erro; ?> </p>
<?php endif; ?>

<form action="" method="POST">
    <label>Nome:</label><br>
    <input type="text" name="nome" value="<?php echo htmlspecialchars($cliente['nome']); ?>"><br><br>

    <label>CPF (000.000.000-00):</label><br>
    <input type="text" name="cpf" value="<?php echo htmlspecialchars($cliente['cpf']); ?>" placeholder="000.000.000-00" maxlength="14"><br><br>

    <label>E-mail:</label><br>
    <input type="email" name="email" value="<?php echo htmlspecialchars($cliente['email']); ?>"><br><br>

    <label>Telefone:</label><br>
    <input type="text" name="telefone" value="<?php echo htmlspecialchars($cliente['telefone']); ?>"><br><br>

    <label>Endereço:</label><br>
    <input type="text" name="endereco" value="<?php echo htmlspecialchars($cliente['endereco']); ?>" style="width: 300px;"><br><br>

    <button type="submit">Salvar Alterações</button>
</form>

<br>
<a href="clientes.php">Cancelar e Voltar</a>

</body>
</html>

