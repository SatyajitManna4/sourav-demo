<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
class EmployeeController extends BaseController
{
    public function data()
    {
        $employee = new EmployeeModel();
        $data['employee'] = $employee->findAll();

        return view('EmployeeModel',$data);
    }

}
?>