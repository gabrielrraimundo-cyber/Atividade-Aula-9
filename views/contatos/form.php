<?php
/**
 * @var string $modo            'create' | 'edit'
 * @var object|null $contato   Contato-like com props id/nome/email/telefone
 * @var string $erro
 */
?>

<h2><?= $modo === 'edit' ? 'Editar Contato' : 'Cadastrar Novo Contato' ?></h2>

<?php if (!empty($erro)): ?>
  <p style="color: red;"><?= htmlspecialchars($erro) ?></p>
<?php endif; ?>

<?php
$acao = $modo === 'edit'
  ? ('index.php?page=contatos_edit&id=' . (int)($contato->id ?? 0))
  : 'index.php?page=contatos_form';

$nome = htmlspecialchars($contato->nome ?? '');
$email = htmlspecialchars($contato->email ?? '');
$telefone = htmlspecialchars($contato->telefone ?? '');
?>

<form action="<?= $acao ?>" method="POST">
  <label>Nome:</label><br>
  <input type="text" name="nome" value="<?= $nome ?>"><br><br>

  <label>E-mail:</label><br>
  <input type="email" name="email" value="<?= $email ?>"><br><br>

  <label>Telefone:</label><br>
  <input type="text" name="telefone" value="<?= $telefone ?>"><br><br>

  <button type="submit"><?= $modo === 'edit' ? 'Atualizar' : 'Salvar' ?></button>
</form>

<br>
<a href="index.php?page=contatos">Voltar para a Listagem</a>

