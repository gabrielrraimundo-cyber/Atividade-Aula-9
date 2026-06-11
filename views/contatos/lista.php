<?php
/** @var array $contatos */
?>

<h2>Gerenciar Contatos</h2>
<p><a href="index.php?page=contatos_form">+ Cadastrar Novo Contato</a></p>

<table>
  <thead>
    <tr><th>#</th><th>Nome</th><th>E-mail</th><th>Telefone</th><th>Ações</th></tr>
  </thead>
  <tbody>
    <?php foreach ($contatos as $indice => $contato): ?>
      <?php
        $num = $indice + 1;
        $id = (int)$contato->id;
        $nome = htmlspecialchars($contato->nome);
        $email = htmlspecialchars($contato->email);
        $fone = htmlspecialchars($contato->telefone);
      ?>
      <tr>
        <td><?= $num ?></td>
        <td><?= $nome ?></td>
        <td><?= $email ?></td>
        <td><?= $fone ?></td>
        <td>
          <a href="index.php?page=contatos_edit&id=<?= $id ?>">Editar</a> |
          <a href="index.php?page=contatos_delete&id=<?= $id ?>">Excluir</a>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

