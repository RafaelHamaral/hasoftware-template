<?php

require_once BASE_PATH . '/config/database.php';

class ProjetoCatalogoModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = getPDO();
    }

    /**
     * @return array<string, string>
     */
    public function allowedStatuses(): array
    {
        return [
            'demonstracao' => 'Demonstração',
            'em_andamento' => 'Em andamento',
            'publicado' => 'Publicado',
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function listPublic(): array
    {
        $stmt = $this->db->query(
            'SELECT id, titulo, descricao, tecnologias, status, imagem, demo_url, ordem
             FROM projetos_catalogo
             WHERE visivel = 1
             ORDER BY ordem ASC, id ASC'
        );
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return is_array($rows) ? $rows : [];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function listAll(): array
    {
        $stmt = $this->db->query(
            'SELECT id, titulo, descricao, tecnologias, status, imagem, demo_url, ordem, visivel, criado_em
             FROM projetos_catalogo
             ORDER BY ordem ASC, id ASC'
        );
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return is_array($rows) ? $rows : [];
    }

    public function findById(int $id): ?array
    {
        if ($id <= 0) {
            return null;
        }

        $stmt = $this->db->prepare(
            'SELECT id, titulo, descricao, tecnologias, status, imagem, demo_url, ordem, visivel, criado_em
             FROM projetos_catalogo
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return is_array($row) ? $row : null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO projetos_catalogo
                (titulo, descricao, tecnologias, status, imagem, demo_url, ordem, visivel, criado_em)
             VALUES
                (:titulo, :descricao, :tecnologias, :status, :imagem, :demo_url, :ordem, :visivel, NOW())'
        );

        return $stmt->execute($this->bind($data));
    }

    public function update(int $id, array $data): bool
    {
        if ($id <= 0) {
            return false;
        }

        $params = $this->bind($data);
        $params['id'] = $id;
        $stmt = $this->db->prepare(
            'UPDATE projetos_catalogo
             SET titulo = :titulo,
                 descricao = :descricao,
                 tecnologias = :tecnologias,
                 status = :status,
                 imagem = :imagem,
                 demo_url = :demo_url,
                 ordem = :ordem,
                 visivel = :visivel
             WHERE id = :id'
        );

        return $stmt->execute($params);
    }

    public function delete(int $id): bool
    {
        if ($id <= 0) {
            return false;
        }

        $stmt = $this->db->prepare('DELETE FROM projetos_catalogo WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }

    /**
     * @param array<string, mixed> $data
     * @return array<string, mixed>
     */
    private function bind(array $data): array
    {
        $imagem = trim((string) ($data['imagem'] ?? ''));
        $demo = trim((string) ($data['demo_url'] ?? ''));

        return [
            'titulo' => (string) ($data['titulo'] ?? ''),
            'descricao' => (string) ($data['descricao'] ?? ''),
            'tecnologias' => (string) ($data['tecnologias'] ?? ''),
            'status' => (string) ($data['status'] ?? 'publicado'),
            'imagem' => $imagem !== '' ? $imagem : null,
            'demo_url' => $demo !== '' ? $demo : null,
            'ordem' => (int) ($data['ordem'] ?? 0),
            'visivel' => !empty($data['visivel']) ? 1 : 0,
        ];
    }
}
