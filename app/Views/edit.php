<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .container
        {
            position: relative;
            margin: auto;
            text-align: center;
            border: 2px solid black;
            width: 60%;
            height: 100%;
            margin-top: 7rem;
            background-color: antiquewhite;
        }
        .heading a
        {
            /* background-color: aquamarine; */
            /* border: 2px solid black;    */
            /* display: inline-block;
            width: 50px;
            height: 50px;
            text-align: center; */
        }
        .heading h1{
            text-transform: uppercase;
        }
        .body #input_field label
        {
            /* display: block;
            align-items: center;
            justify-content: center;
            flex-direction: column; */
            /* border: 2px solid black; */
            display: inline-block;
            width: 150px;
            /* margin-right: 100px; */
            padding-left: 0px;
            font-size: larger;
            text-align: left;
            font-size:20px;
            text-transform: uppercase;


        }
        .body #input_field label input
        {
                /* display: inline-block;
                height: 40px; */
        }
        .input1
        {
            width: 250px;
            height: 40px;
            /* background-color:antiquewhite ; */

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
         #n1
        {
            width: 330px;
        } 
        #btn-submit
        {
            display: inline-block;
            width: 100px;
            height: 50px;
            border-radius: 10px;
            background-color:darkseagreen;
            font-size: larger;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            color: brown;
        }
        #btn-back
        {
            display: inline-block;
            width: 100px;
            height: 50px;
            border-radius: 10px;
            background-color:darkseagreen;
            font-size: larger;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            cursor: pointer;
            position: relative;
            left: 70px;
            bottom: 10px;
            text-decoration: none;


        }
        #btn a
        {
            text-decoration: none;
        }
        /* #btn-submit:hover
        {
            background-color: darkgreen;
        } */
       
    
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
            </div>

            <div class="body">
                <form action="<?= base_url('employee-update/'.$employee['id']) ?>" method="post">
                    <div id="input_field">
                        <?= csrf_field() ?>
                <label id="n1">Name</label>
                <input type="text" name="name" class="input1" value="<?= $employee['name'] ?>" placeholder="Enter Name">
                <br><br>
                <label>Email</label>
                <input type="email" class="input1" name="email" value="<?= $employee['email'] ?>" placeholder="Enter Email">
                <br><br>
                <label>Phone No</label>
                <input type="number" class="input1" name="phone" value="<?= $employee['phone'] ?>" name="phone" >
                <br><br>
                <label>Designation</label>
                <input type="text" class="input1" name="deignation" value="<?= $employee['deignation'] ?>">
                <br><br>

                <label>Salary</label>
                <input type="number" class="input1" name="salary" value="<?= $employee['salary'] ?>">
                <br><br>
                <label id="access1">Access_level</label>
                <!-- <input type="text" name="access_level"> -->
                 <select name="access_level" id="">
                    <option value="admin">ADMIN</option>
                    <option value="manager">MANAGER</option>
                    <option value="employee">EMPLOYEE</option>
                 </select>
                 <br><br>
                <label>Status</label>
                <select name="status" id="">
                    <option value="active">ACTIVE</option>
                    <option value="inactive">INACTIVE</option>
                 </select>
                <br><br>
                <button type="submit" id="btn-submit">Update Data</button>
                <button id="btn-back"><a href="<?= base_url('employee') ?>">Back</a></button>
                </div>

                
                </form>
                
            </div>
        </div>
</body>
</html>