<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class Employee extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'unsigned'=> true,
                'auto_increment' =>true,


            ],
            'name'=> [
                'type' =>'varchar',
                'constraint'=>100,

            ],
            'email'=>[
                'type'=>'varchar',
                'constraint'=>150,
                'unique' =>'true',
            ],
            'phone'=>[
                'type'=>'varchar',
                'constraint'=>20,
            ],
            'deignation'=>[
                'type'=>'varchar',
                'constraint'=>100,
            ],
            'salary' =>[
                'type'=>'decimal',
                'constraint'=>10,2,
            ],
            'access_level'=>[
                'type'=>'enum',
                'constraint'=>[
                    'admin','manager','employee'
                ],

            ],
            'status' => [
                'type'=>'enum',
                'constraint'=>[
                    'active','inactive'
                ],
                'default'=>'active',

            ],
            'created_at' =>[
                'type'=>'TIMESTAMP',
                'default'=> new RawSql('CURRENT_TIMESTAMP'),
            ], 

        ]);
        $this->forge->addKey('id',true);
        $this->forge->createTable('employee');
        
    }

    public function down()
    {
        $this->forge->dropTable('employee');
    }
}
