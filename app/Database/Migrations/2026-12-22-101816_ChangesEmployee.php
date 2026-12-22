<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class ChangesEmployee extends Migration
{
    public function up()
    {
        //
        $field =[
            'deignation'=>[
                'type'=>'enum',
                'constraint'=>['Manager','HR','Junior Developer','Tester','Team Lead','Senior Developer'],
                'default' => 'Junior Developer',
                'null' => false,
            ]
        ];
        $this->forge->modifyColumn('employee',$field);
    }

    public function down()
    {
        //

    }
}
