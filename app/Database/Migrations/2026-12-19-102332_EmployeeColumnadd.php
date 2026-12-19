<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EmployeeColumnadd extends Migration
{
    public function up()
    {
        //
        $field = [
            'updated_at'=>[
                'type'=>'DATETIME',
                'null'=>true,
                'default'=>null,
            ]
        ];
        $this->forge->addColumn('employee',$field);
    }

    public function down()
    {
        //
    }
}
