<?php namespace App\Model;
    use CodeIgniter\Model;
    class EmployeeModel extends Model
    {
        protected $table = 'employee';
        protected $primaryKey = 'id';
        protected $allowedFields=[
            'name',
            'email',
            'phone',
            'deignation',
            'salary',
            'access_level',
            'status',
            'create_at',
        ];
    }
?>