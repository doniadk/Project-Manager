<?php
declare(strict_types=1);

use Migrations\BaseMigration;

class ChangeProgresTypeInTaches extends BaseMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/migrations/4/en/migrations.html#the-change-method
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('taches');
        $table->changeColumn('progres', 'string', [
            'limit' => 50,
            'null' => false,
            'default' => 'en_cours',
        ]);
        $table->update();
    }

}
