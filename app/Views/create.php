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
        .heading
        {
            font-size: medium;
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
        .body label
        {
            font-size: large;
        }
        #btn
        {
            position: fixed;
            top: 16px;
            right: 16px;
            padding: 12px 14px;
            font-size: larger;
        }
    </style>
</head>
<body>
         <div class="container">
            <div class="heading">
                
                <h1>Enter Employee Details</h1>
                <br>
                <button id="btn"><a href="<?= base_url('employee') ?>">Go Back</a></button>
            </div>

            <div class="body">
                <form action="<?= base_url('employee-store') ?>" method="post">
                <label>Name</label><br>
                <input type="text" name="name" placeholder="Enter Name" required>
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
                <button type="submit">Save Data</button>
                </form>
            </div>
        </div>
</body>
</html>