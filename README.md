# Atividade Aula 26 — Cadastro de Clientes e Produtos (PHP + MySQL)

Este projeto implementa a parte de **cadastrar, listar, editar e excluir**:
- **Clientes** (CPF é validado e deve ter 14 caracteres no formato `000.000.000-00`)
- **Produtos** (inclui cadastro com **upload de imagem**)

Também existe o módulo de **Contatos**, que funciona como exemplo de fluxo CRUD.

---

## Estrutura principal (arquivos)

### 1) Cadastro e Listagem de Clientes

- **`cadastro_cliente.php`**
  - Exibe o formulário para cadastrar um cliente.
  - Ao enviar (POST):
    - Valida campos obrigatórios: `nome`, `cpf`, `email`.
    - Valida o tamanho do CPF: deve ter exatamente **14 caracteres**.
    - Insere em `clientes`:
      ```sql
      INSERT INTO clientes (nome, cpf, email, telefone, endereco) VALUES (?, ?, ?, ?, ?)
      ```
    - Redireciona para `clientes.php`.

- **`clientes.php`** (criada neste trabalho)
  - Página de listagem de clientes.
  - Inclui:
    - `config.php` (cria a variável `$pdo`)
    - `cabecalho.php`
    - `funcoes_cliente` (funções de busca e renderização)
  - Mostra:
    - Link para `cadastro_cliente.php`
    - Tabela com clientes e links:
      - `editar_cliente.php?id=...`
      - `excluir_cliente.php?id=...`

- **`editar_cliente.php`** (criada neste trabalho)
  - Recebe `id` por GET e busca o cliente na tabela `clientes`.
  - Ao enviar (POST):
    - Valida `nome`, `cpf`, `email`.
    - Valida CPF com `strlen($cpf) === 14`.
    - Atualiza:
      ```sql
      UPDATE clientes SET nome=?, cpf=?, email=?, telefone=?, endereco=? WHERE id=?
      ```
    - Redireciona para `clientes.php`.

- **`excluir_cliente.php`** (criada neste trabalho)
  - Recebe `id` por GET e mostra uma tela de confirmação.
  - Ao confirmar (POST):
    - Executa:
      ```sql
      DELETE FROM clientes WHERE id=?
      ```
    - Redireciona para `clientes.php`.

- **`funcoes_cliente`**
  - Contém as funções:
    - `obterClientes(PDO $pdo)`
    - `exibirTabelaClientes(array $clientes)`
  - Gera a tabela HTML com os botões de ação (editar/excluir).

---

### 2) Cadastro e Listagem de Produtos

- **`cadastro_produto.php`**
  - Exibe o formulário de cadastro de produto (inclui imagem).
  - Ao enviar (POST):
    - Valida obrigatórios: `nome`, `preco`, `estoque`.
    - Verifica preço como número positivo.
    - Verifica estoque como inteiro não negativo.
    - Upload de imagem:
      - Aceita apenas: `jpg`, `jpeg`, `png`, `webp`
      - Salva em `uploads/` com nome único:
        ```php
        $nomeArquivo = uniqid('prod_') . '.' . $extensao;
        ```
    - Insere em `produtos`:
      ```sql
      INSERT INTO produtos (nome, descricao, preco, estoque, imagem) VALUES (?, ?, ?, ?, ?)
      ```
    - Redireciona para `produtos.php`.

- **`produtos.php`** (criada neste trabalho)
  - Página de listagem de produtos.
  - Inclui:
    - `config.php`
    - `cabecalho.php`
    - `funcoes_produtos.php`
  - Mostra:
    - Link para `cadastro_produto.php`
    - Tabela com imagem (se existir) e dados do produto.

- **`editar_produto.php`** (já existia no projeto)
  - Recebe `id` por GET e busca o produto.
  - Ao enviar (POST):
    - Valida campos.
    - Se houver nova imagem:
      - Salva nova imagem em `uploads/`
      - Remove a imagem antiga, se existir.
    - Atualiza:
      ```sql
      UPDATE produtos SET nome=?, descricao=?, preco=?, estoque=?, imagem=? WHERE id=?
      ```
    - Redireciona para `produtos.php`.

- **`funcoes_produtos.php`**
  - Contém:
    - `obterProdutos(PDO $pdo)`
    - `exibirTabelaProdutos(array $produtos)`
  - Gera a tabela HTML exibindo dados e miniatura.

---

## Como testar rapidamente (fluxo)

1. Abra `index.php`.
2. Clique em **Clientes**.
3. Use **+ Cadastrar Novo Cliente**.
4. Após salvar, confira em `clientes.php` se aparece na listagem.
5. Clique em **Editar** ou **Excluir**.
6. Clique em **Produtos**.
7. Use **+ Cadastrar Novo Produto**.
8. Envie imagem junto ao cadastro.
9. Confira a listagem em `produtos.php`.

---

## Observações importantes

- O banco usado em `config.php` está apontando para:
  - `DB_NAME = 'agenda'`
- As tabelas esperadas são:
  - `clientes(id, nome, cpf, email, telefone, endereco, ...)`
  - `produtos(id, nome, descricao, preco, estoque, imagem, ...)`
- As consultas usam **PDO preparado** (boas práticas contra SQL Injection).

---

Se quiser, posso também:
- Criar a página `excluir_produto.php` (caso o professor peça CRUD completo para produtos)
- Melhorar as mensagens de erro/validações (CPF com regex, por exemplo)

