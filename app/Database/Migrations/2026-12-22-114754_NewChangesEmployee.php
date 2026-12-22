<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class NewChangesEmployee extends Migration
{
    public function up()
    {
        //
        $field =[
            'deignation'=>[
                'type'=>'enum',
                'constraint'=>['Manager','HR','Junior Developer','Tester','Team Lead','Senior Developer','Intern'],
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
