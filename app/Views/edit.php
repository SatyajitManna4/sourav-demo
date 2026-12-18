<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .container
        {
            text-align: center;
        }
        .heading a
        {
            background-color: aquamarine;
            border: 2px solid black;   
        }
        .data
        {
            display: flex;
            justify-content:center;
            align-items: center;
            margin: 2rem;
           
        }
        .t_data{
            border: 2px solid black;
            border-collapse:collapse;
        
        }
    </style>
</head>
<body>
         <div class="container">
            <div class="heading">
                <?php
                    if(session()->getFlashdata('status'))
                        {
                            echo "<h2 style='color : green'>".session()->getFlashdata('status')."</h2>";
                        } 
                ?>
                <h1>Update Employee Details</h1>
                <br>
                <button><a href="<?= base_url('employee') ?>">Back</a></button>
            </div>

            <div class="body">
                <form action="<?= base_url('employee-update/'.$employee['id']) ?>" method="post">
                <label>Name</label> <br>
                <input type="text" name="name" value="<?= $employee['name'] ?>" placeholder="Enter Name">
                <br>
                <label>Email</label><br>
                <input type="email" name="email" value="<?= $employee['email'] ?>" placeholder="Enter Email">
                <br>
                <label>Phone No</label><br>
                <input type="number" name="phone" value="<?= $employee['phone'] ?>" name="phone" >
                <br>
                <label>Designation</label><br>
                <input type="text" name="deignation" value="<?= $employee['deignation'] ?>">
                <br>

                <label>Salary</label><br>
                <input type="number" name="salary" value="<?= $employee['salary'] ?>">
                <br>
                <label>Access_level</label><br>
                <!-- <input type="text" name="access_level"> -->
                 <select name="access_level" id="">
                    <option value="admin">ADMIN</option>
                    <option value="manager">MANAGER</option>
                    <option value="employee">EMPLOYEE</option>
                 </select>
                 <br>
                <label>Status</label><br>
                <select name="status" id="">
                    <option value="active">ACTIVE</option>
                    <option value="inactive">INACTIVE</option>
                 </select>
                <br>
                <button type="submit">Update Data</button>
                </form>
            </div>
        </div>
</body>
</html>