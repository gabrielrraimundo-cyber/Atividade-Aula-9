<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/ContatoDAO.php';
require_once __DIR__ . '/models/Contato.php';

include __DIR__ . '/views/cabecalho.php';

$pdo = getPDO();
$contatoDAO = new ContatoDAO($pdo);


echo "<p><a href='index.php?page=contatos'>Contatos</a> | <a href='clientes.php'>Clientes</a> | <a href='produtos.php'>Produtos</a></p><hr>";

$page = $_GET['page'] ?? 'contatos';

$erro = '';

switch ($page) {
    case 'contatos':
        $contatos = $contatoDAO->findAll();
        include __DIR__ . '/views/contatos/lista.php';
        break;

    case 'contatos_form':
        $modo = 'create';
        $contato = (object)['id' => 0, 'nome' => '', 'email' => '', 'telefone' => ''];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = trim($_POST['nome'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telefone = trim($_POST['telefone'] ?? '');

            if (empty($nome) || empty($email)) {
                $erro = 'Os campos Nome e E-mail são obrigatórios.';
                $contato = (object)['id' => 0, 'nome' => $nome, 'email' => $email, 'telefone' => $telefone];
            } else {
                $novo = new Contato(0, $nome, $email, $telefone);
                $contatoDAO->create($novo);
                header('Location: index.php?page=contatos');
                exit;
            }
        }
        include __DIR__ . '/views/contatos/form.php';
        break;

    case 'contatos_edit':
        $id = (int)($_GET['id'] ?? 0);
        $contato = $contatoDAO->findById($id);
        if (!$contato) {
            die('Contato não encontrado.');
        }


        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nome = trim($_POST['nome'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telefone = trim($_POST['telefone'] ?? '');

            if (empty($nome) || empty($email)) {
                $erro = 'Os campos Nome e E-mail são obrigatórios.';
            } else {
                $contato->nome = $nome;
                $contato->email = $email;
                $contato->telefone = $telefone;

                $contatoDAO->update($contato);
                header('Location: index.php?page=contatos');
                exit;
            }
        }

        $modo = 'edit';
        include __DIR__ . '/views/contatos/form.php';
        break;

    case 'contatos_delete':
        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $contatoDAO->delete($id);
        }
        header('Location: index.php?page=contatos');
        exit;

    default:
        $contatos = $contatoDAO->findAll();
        include __DIR__ . '/views/contatos/lista.php';
        break;
}

?>


