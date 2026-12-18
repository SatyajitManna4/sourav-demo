<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        *{
            
            padding: 0px;
            background-color: aliceblue;
        }
        .container
        {
            text-align: center;
           
        }
        .heading h1
        {
           
        }
        .heading a
        {
            background-color: aquamarine;
            border: 2px solid black;   
             padding: 12px 16px;
             text-decoration: none;
             font-size: medium;
        }
        .data
        {
            display: flex;
            justify-content:center;
            align-items: center;
            margin: 2rem;
           
        }
        .t_data,th,td{
            border: 2px solid #cccccc;
            border-collapse:collapse;
            padding: 12px 16px;
        
        }

        #edit1
        {
            display: block;
            width: 50px;
            height: 20px;
            text-align: center;
        }
        #edit2
        {
            display: inline-block;
            background-color:#32CD32;
            height: 25px;
            width: 50px;
            border: 2px solid black;
            text-decoration: none;
            
        }

        #delete2
        {
            display: inline-block;
            background-color: red;
            height: 25px;
            width: 50px;
            border: 2px solid black;
             text-decoration: none;
             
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
            <?php
                    if(session()->getFlashdata('update_status'))
                    {
                        echo "<h2 style='color : green'>".session()->getFlashdata('update_status')."</h2>";
                    } 
            ?>
            <?php
                    if(session()->getFlashdata('delete_status'))
                        {
                            echo "<h2 style='color : red'>".session()->getFlashdata('delete_status')."</h2>";
                        }
            ?>
            <?php
                    if(session()->getFlashdata('error_popup'))
                        {
                            echo "<h2 style='color : red'>".session()->getFlashdata('error_popup')."</h2>";
                        }
            ?>
            <h1>Employee Details</h1>
            <br>

            <a href="<?=site_url('employee-add') ?>">Add Employee</a>
        </div>
        <div class="data">
            <table class="t_data">
                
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
                                <!-- <button id="edit1"></button> -->
                                <a id="edit2" href="<?= site_url('employee-edit/'.$row['id']) ?>">Edit</a>
                                <!-- <button id="delete1">
                                    
                                </button> -->
                                <a  id="delete2" onclick="return confirm('Are You Sure to Delete this record')"  href="<?= site_url('employee-delete/'.$row['id']) ?>">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach;?>
                    </tbody>
                    
                
            </table>
        </div>
    </div>
</body>
</html>