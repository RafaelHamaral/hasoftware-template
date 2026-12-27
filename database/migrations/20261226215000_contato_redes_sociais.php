<?php

declare(strict_types=1);

/**
 * URLs opcionais de redes sociais em Dados de contato.
 * Vazio = o link não aparece no site.
 */
return new class extends Migration {
    public function up(PDO $pdo): void
    {
        $pdo->exec(
            'ALTER TABLE `dados_contato`
                ADD COLUMN `instagram` varchar(500) NULL AFTER `whatsapp`,
                ADD COLUMN `linkedin` varchar(500) NULL AFTER `instagram`,
                ADD COLUMN `facebook` varchar(500) NULL AFTER `linkedin`'
        );
    }

    public function down(PDO $pdo): void
    {
        $pdo->exec(
            'ALTER TABLE `dados_contato`
                DROP COLUMN `facebook`,
                DROP COLUMN `linkedin`,
                DROP COLUMN `instagram`'
        );
    }

    public function supportsDown(): bool
    {
        return true;
    }
};
