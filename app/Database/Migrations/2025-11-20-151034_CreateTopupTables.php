<?php namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTopupTables extends Migration
{
    public function up()
    {
        // roles
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'name' => ['type'=>'VARCHAR','constraint'=>50],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('roles', true);

        // users
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'username' => ['type'=>'VARCHAR','constraint'=>120,'null'=>false],
            'email' => ['type'=>'VARCHAR','constraint'=>150,'null'=>true],
            'password' => ['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'role_id' => ['type'=>'INT','constraint'=>11,'null'=>false,'unsigned'=>true,'default'=>2],
            'created_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('role_id','roles','id','RESTRICT','CASCADE');
        $this->forge->createTable('users', true);

        // games
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'slug' => ['type'=>'VARCHAR','constraint'=>120],
            'name' => ['type'=>'VARCHAR','constraint'=>150],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('games', true);

        // packages
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'game_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'title' => ['type'=>'VARCHAR','constraint'=>200],
            'amount' => ['type'=>'VARCHAR','constraint'=>100],
            'price' => ['type'=>'DECIMAL','constraint'=>'12,2'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('game_id','games','id','CASCADE','CASCADE');
        $this->forge->createTable('packages', true);

        // transactions
        $this->forge->addField([
            'id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true,'auto_increment'=>true],
            'user_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'package_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'game_id' => ['type'=>'INT','constraint'=>11,'unsigned'=>true],
            'player_id' => ['type'=>'VARCHAR','constraint'=>120],
            'status' => ['type'=>'VARCHAR','constraint'=>30,'default'=>'pending'],
            'created_at' => ['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id','users','id','CASCADE','CASCADE');
        $this->forge->addForeignKey('package_id','packages','id','SET NULL','CASCADE');
        $this->forge->addForeignKey('game_id','games','id','SET NULL','CASCADE');
        $this->forge->createTable('transactions', true);
    }

    public function down()
    {
        $this->forge->dropTable('transactions', true);
        $this->forge->dropTable('packages', true);
        $this->forge->dropTable('games', true);
        $this->forge->dropTable('users', true);
        $this->forge->dropTable('roles', true);
    }
}
