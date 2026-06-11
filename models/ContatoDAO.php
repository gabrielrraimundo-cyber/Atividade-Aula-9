<?php



require_once __DIR__ . '/Contato.php';

class ContatoDAO
{
    public function __construct(private PDO $pdo)
    {
    }

    /** @return Contato[] */
    public function findAll(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM contatos ORDER BY nome');
        $rows = $stmt->fetchAll();

        $result = [];
        foreach ($rows as $row) {
            $result[] = new Contato(
                (int)$row['id'],
                (string)$row['nome'],
                (string)$row['email'],
                (string)($row['telefone'] ?? '')
            );
        }

        return $result;
    }

    public function findById(int $id): ?Contato
    {
        $stmt = $this->pdo->prepare('SELECT * FROM contatos WHERE id = ?');
        $stmt->execute([$id]);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }

        return new Contato(
            (int)$row['id'],
            (string)$row['nome'],
            (string)$row['email'],
            (string)($row['telefone'] ?? '')
        );
    }

    public function create(Contato $contato): void
    {
        $stmt = $this->pdo->prepare('INSERT INTO contatos (nome, email, telefone) VALUES (?, ?, ?)');
        $stmt->execute([$contato->nome, $contato->email, $contato->telefone]);
    }

    public function update(Contato $contato): void
    {
        $stmt = $this->pdo->prepare('UPDATE contatos SET nome = ?, email = ?, telefone = ? WHERE id = ?');
        $stmt->execute([$contato->nome, $contato->email, $contato->telefone, $contato->id]);
    }

    public function delete(int $id): void
    {
        $stmt = $this->pdo->prepare('DELETE FROM contatos WHERE id = ?');
        $stmt->execute([$id]);
    }
}

