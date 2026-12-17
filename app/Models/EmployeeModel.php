<<<<<<< HEAD
<?php namespace App\Models;

=======
<?php namespace App\Model;
>>>>>>> d03ae9d05bfa2682e53a3ccc212146b995c9afb9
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