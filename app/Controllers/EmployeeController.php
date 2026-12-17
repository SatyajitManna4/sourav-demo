<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
class EmployeeController extends BaseController
{
    public function data()
    {
        $employee = new EmployeeModel();
        $data['employee1'] = $employee->findAll();

        return view('EmployeeView',$data);
    }

    public function create()
    {
        return view('create');
    }

    public function store()
    {
        $employee = new EmployeeModel();
        $data =[
            'name'=>$this->request->getPost('name'),
            'email'=>$this->request->getPost('email'),
            'phone'=>$this->request->getPost('phone'),
            'deignation'=>$this->request->getPost('deignation'),
            'salary'=>$this->request->getPost('salary'),
            'access_level'=>$this->request->getPost('access_level'),
            'status'=>$this->request->getPost('status'),
            'created_at'=>$this->request->getPost('created_at'),
           
            // 'access_level',
        ];
        $employee->save($data);
        return redirect()->to(base_url('employee'));
    }

    public function edit($id)
    {
        $employee= new EmployeeModel();
        $data['employee'] = $employee->find($id);
        return view('edit',$data);
        
    }
}
?>