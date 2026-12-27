<?php

declare(strict_types=1);

/**
 * Campos extras do formulário público: empresa, WhatsApp, serviço e orçamento.
 */
return new class extends Migration {
    public function up(PDO $pdo): void
    {
        $pdo->exec(
            'ALTER TABLE `mensagens_contato`
                ADD COLUMN `empresa` varchar(180) NULL AFTER `email`,
                ADD COLUMN `whatsapp` varchar(20) NULL AFTER `empresa`,
                ADD COLUMN `servico_desejado` varchar(40) NULL AFTER `whatsapp`,
                ADD COLUMN `orcamento` varchar(40) NULL AFTER `servico_desejado`'
        );
    }

    public function down(PDO $pdo): void
    {
        $pdo->exec(
            'ALTER TABLE `mensagens_contato`
                DROP COLUMN `orcamento`,
                DROP COLUMN `servico_desejado`,
                DROP COLUMN `whatsapp`,
                DROP COLUMN `empresa`'
        );
    }

    public function supportsDown(): bool
    {
        return true;
    }
};
