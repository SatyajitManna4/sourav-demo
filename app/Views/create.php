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
                
                <h1>Enter Employee Details</h1>
                <br>
                
            </div>

            <div class="body">
                <form action="<?= base_url('employee-store') ?>" method="post">
                    <?= csrf_field() ?>
                <label  id="n1">Name</label><br>
                <input type="text"  name="name" placeholder="Enter Name" required>
                <br>
                <label>Email</label><br>
                <input type="email" name="email" placeholder="Enter Email" required>
                <br>
                <label>Phone No</label><br>
                <input type="number" name="phone" maxlength="10" >
                <br>
                <label>Designation</label><br>
                <input type="text" name="deignation" required>
                <br>

                <label>Salary</label><br>
                <input type="number" name="salary" required>
                <br>
                <label id="access1">Access_level</label><br>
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
                <button id="btn-submit" type="submit">Save Data</button>
                <button id="btn-back"><a href="<?= base_url('employee') ?>">Go Back</a></button>
                </form>
            </div>
        </div>
</body>
</html>