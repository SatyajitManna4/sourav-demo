<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
class EmployeeController extends BaseController
{
    public function data()
    {
        $employee = new EmployeeModel();
        $data['employee1'] = $employee->orderBy('id', 'DESC')->findAll();

        return view('EmployeeView',$data);
    }

    public function create()
    {
        return view('create');
    }

    public function store()
    {
         $rules = [
            'name' => [
                'rules'  => 'required|alpha_space|min_length[1]|max_length[100]',
                'errors' => [
                    'required'    => 'Employee name is required!',
                    'alpha_space' => 'Name can only contain letters and spaces!',
                    'min_length'  => 'Name must be at least 1 characters long!',
                            ]
                    ],
            'email' => [
                'rules'  => 'required|valid_email|is_unique[employee.email]',
                'errors' => [
                    'required'    => 'email is required!',
                    'valid_email' => 'Please enter a valid email address!',
                    'is_unique'   => 'This email is already used!'
                ]
            ],

            'phone' => [
                'rules'  => 'required|numeric|min_length[10]|max_length[10]',
                'errors' => [
                    'required'   => 'Phone number is required!',
                    'numeric'    => 'Phone number must contain only digits!',
                    'exact_length' => 'Phone number must be exactly 10 digits!',
                    'min_length' => 'phone no should be exact 10 digit',
                    'max_length' => 'phone no should be exact 10 digit',
                ]
            ],

            'status' => 'required|in_list[active,inactive]',
            'salary' => 'required|decimal|greater_than[0]',
            'deignation' => 'required|in_list[Manager,HR,Junior Developer,Tester,Team Lead,Senior Developer,Intern]',
            'access_level' => 'required|in_list[admin,manager,employee]',
            
         ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $employee = new EmployeeModel();
        $raw_salary = $this->request->getPost('salary');
        // $formatted_salary = round((float) $raw_salary , 2);
        $formatted_salary = number_format((float)$raw_salary, 2 , '.' , '');


        $data =[
            'name'=>$this->request->getPost('name'),
            'email'=>$this->request->getPost('email'),
            'phone'=>$this->request->getPost('phone'),
            'deignation'=>$this->request->getPost('deignation'),
            'salary'=>$formatted_salary,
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
        $rules = [
            'name' => [
                'rules'  => 'required|alpha_space|min_length[3]|max_length[100]',
                'errors' => [
                    'required'    => 'Employee name is required!',
                    'alpha_space' => 'Name can only contain letters and spaces!',
                    'min_length'  => 'Name must be at least 3 characters long!',
                            ]
                    ],
            'email' => [
                'rules'  => 'required|valid_email',
                'errors' => [
                    'required'    => 'email is required!',
                    'valid_email' => 'Please enter a valid email address!',
                    'is_unique'   => 'This email is already used!'
                ]
            ],

            'phone' => [
                'rules'  => 'required|numeric|min_length[10]|max_length[10]',
                'errors' => [
                    'required'   => 'Phone number is required!',
                    'numeric'    => 'Phone number must contain only digits!',
                    'exact_length' => 'Phone number must be exactly 10 digits!',
                    'min_length' => 'phone no should be exact 10 digit',
                    'max_length' => 'phone no should be exact 10 digit',
                ]
            ],

            'status' => 'required|in_list[active,inactive]',
            // 'salary' => ''
            'salary' => 'required|decimal|greater_than[0]',
            'deignation' =>'required|in_list[Manager,HR,Junior Developer,Tester,Team Lead,Senior Developer,Intern]',
            'access_level' => 'required|in_list[admin,manager,employee]',
            //'admin','manager','employee'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $employee= new EmployeeModel();
        $employee->find($id);
         $raw_salary = $this->request->getPost('salary');
        // $formatted_salary = round((float) $raw_salary , 2);
        $formatted_salary = number_format((float)$raw_salary, 2 , '.' , '');

        $data =[
            'name'=>$this->request->getPost('name'),
            'email'=>$this->request->getPost('email'),
            'phone'=>$this->request->getPost('phone'),
            'deignation'=>$this->request->getPost('deignation'),
            'salary'=>$formatted_salary,
            'access_level'=>$this->request->getPost('access_level'),
            'status'=>$this->request->getPost('status'),
            'created_at'=>$this->request->getPost('created_at'),
           
            // 'access_level',
        ];

            $employee->update($id,$data);
            return redirect()->to(base_url('employee'))->with('update_status','Employee data updated successfully');


    }

    public function delete($id)
    {
        $employee= new EmployeeModel();
        $employee->delete($id);
        $employee->update($id,['status'=>'inactive']);
        return redirect()->to(base_url('employee'))->with('delete_status','Data Deleted Successfully');
    }
}
?>