<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class UpdateEmployee extends Migration
{
    public function up()
    {
        //
        $field=[
            'deleted_at'=>[
                'type'=>'DATETIME',
                'null'=> true,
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
