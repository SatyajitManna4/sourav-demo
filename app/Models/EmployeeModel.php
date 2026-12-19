<?php namespace App\Models;

    use CodeIgniter\Model;
    class EmployeeModel extends Model
    {
        protected $table = 'employee';
        protected $primaryKey = 'id';
        protected $useSoftDeletes = true;
        protected $deletedField = 'deleted_at';
        protected $useTimestamps = true;
        protected $updatedField = 'updated_at';
        protected $allowedFields=[
            'name',
            'email',
            'phone',
            'deignation',
            'salary',
            'access_level',
            'status',
            'create_at',
            'updated_at',
        ];
    }
?>