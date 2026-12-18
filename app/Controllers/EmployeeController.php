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
         $rules = [
            'email' => [
                'rules'  => 'required|valid_email|is_unique[employee.email]',
                'errors' => [
                    'is_unique' => 'This email is already used!'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            
            $errorMsg = $this->validator->getError('email');
            
            return redirect()->back()->withInput()->with('error_popup', $errorMsg);
        }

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
        return redirect()->to(base_url('employee'))->with('status','Employee added successfully');
    }

    public function edit($id)
    {
        $employee= new EmployeeModel();
        $data['employee'] = $employee->find($id);
        return view('edit',$data);

    }
    public function update($id)
    {
        $employee= new EmployeeModel();
        $employee->find($id);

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

            $employee->update($data);
            return redirect()->to(base_url('employee'))->with('update_status','Employee data updated successfully');


    }

    public function delete($id)
    {
        $employee= new EmployeeModel();
        $employee->delete($id);
        return redirect()->to(base_url('employee'))->with('delete_status','Data Deleted Successfully');
    }
}
?>