<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <div class="heading">
            <h1>Employee Details</h1>
            <br>
            <a href="<?=site_url('employee-add') ?>">Add Employee</a>
        </div>
        <div class="data">
            <table>
                
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>NAME</th>
                            <th>EMAIL</th>
                            <th>PHONE</th>
                            <th>DESIGNATON</th>
                            <th>SALARY</th>
                            <th>ACCESS_LEVEL</th>
                            <th>STATUS</th>
                            <th>CREATED_AT</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach($employee1 as $row): ?>
                        
                        <tr>
                            <td><?= $row['id']?></td>
                            <td><?=  $row['name'] ?></td>
                            <td><?=  $row['email'] ?></td>
                            <td><?=  $row['phone'] ?></td>
                            <td><?=  $row['deignation'] ?></td>
                            <td><?=  $row['salary'] ?></td>
                            <td><?=  $row['access_level'] ?></td>
                            <td><?=  $row['status'] ?></td>
                            <td><?=  $row['created_at'] ?></td>
                            <td>
                                <button><a href="<?= site_url('employee-edit',$row['id']) ?>">Edit</a></button>
                                <button><a href="">Delete</a></button>
                            </td>
                        </tr>
                        <?php endforeach;?>
                    </tbody>
                    
                
            </table>
        </div>
    </div>
</body>
</html>