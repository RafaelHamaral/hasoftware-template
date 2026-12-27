<?php

declare(strict_types=1);

/**
 * Catálogo público de projetos (imagem, descrição, tecnologias, status, demo).
 * Sem dados de clientes: a listagem começa vazia até o painel cadastrar.
 */
return new class extends Migration {
    public function up(PDO $pdo): void
    {
        $pdo->exec(
            'CREATE TABLE `projetos_catalogo` (
                `id` int(11) NOT NULL AUTO_INCREMENT,
                `titulo` varchar(180) NOT NULL,
                `descricao` text NOT NULL,
                `tecnologias` varchar(255) NOT NULL DEFAULT \'\',
                `status` varchar(32) NOT NULL DEFAULT \'publicado\',
                `imagem` varchar(255) NULL,
                `demo_url` varchar(500) NULL,
                `ordem` int(11) NOT NULL DEFAULT 0,
                `visivel` tinyint(1) NOT NULL DEFAULT 1,
                `criado_em` datetime NOT NULL,
                PRIMARY KEY (`id`),
                KEY `idx_projetos_catalogo_lista` (`visivel`, `ordem`, `id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci'
        );
    }

    public function down(PDO $pdo): void
    {
        $pdo->exec('DROP TABLE IF EXISTS `projetos_catalogo`');
    }

    public function supportsDown(): bool
    {
        return true;
    }
};
