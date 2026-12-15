<?php
/**
 * @noinspection PhpUnused
 * phpcs:disable PSR1.Classes.ClassDeclaration.MissingNamespace
 */
declare(strict_types=1);

use Migrations\BaseMigration;
use Migrations\Db\Adapter\MysqlAdapter;

/**
 * Class BinaryId
 */
class IdLength extends BaseMigration
{
    /**
     * Apply migrations
     *
     * @return void
     */
    public function up(): void
    {
        $table = $this->table('token_tokens');

        if ($this->getAdapter()->getAdapterType() === 'mysql') {
            $table->changeColumn('id', 'string', ['limit' => 32, 'collation' => 'utf8_bin']);
        } else {
            $table->changeColumn('id', 'string', ['limit' => 32]);
        }
        $table->save();
    }
}
