<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 16px;
            background-color: aliceblue;
        }
        .main-container {
            text-align: center;
        }
        .heading h1 {
            font-size: 2em;
            font-weight: bold;
            margin: 0.67em 0;
        }
        /* .heading a {
            display: inline-block;
            background-color: aquamarine;
            border: 2px solid black;
            padding: 12px 16px;
            text-decoration: none;
            font-size: medium;
            color: #0000ee;
        } */
        .form-box {
            max-width: 700px;
            margin: 2rem auto 0 auto;
            text-align: left;
        }
        .data {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 2rem;
        }
        .t_data, .t_data th, .t_data td {
            border: 2px solid #cccccc;
            border-collapse: collapse;
            padding: 12px 16px;
        }
        /* #edit2 {
            display: inline-block;
            box-sizing: content-box;
            background-color: #32CD32;
            height: 25px;
            width: 50px;
            border: 2px solid black;
            text-decoration: none;
            color: #0000ee;
            line-height: 25px;
        } */
        /* #delete2 {
            display: inline-block;
            box-sizing: content-box;
            background-color: red;
            height: 25px;
            width: 50px;
            border: 2px solid black;
            text-decoration: none;
            color: #0000ee;
            line-height: 25px;
        } */
    </style>
</head>
<body>
    <div class="main-container">
        <div class="heading">
            <?php
                if (session()->getFlashdata('status')) {
                    echo "<h2 style='color : green'>" . esc(session()->getFlashdata('status')) . "</h2>";
                }
            ?>
            <?php
                if (session()->getFlashdata('update_status')) {
                    echo "<h2 style='color : green'>" . esc(session()->getFlashdata('update_status')) . "</h2>";
                }
            ?>
            <?php
                if (session()->getFlashdata('delete_status')) {
                    echo "<h2 style='color : red'>" . esc(session()->getFlashdata('delete_status')) . "</h2>";
                }
            ?>
            <?php
                if (session()->getFlashdata('error_popup')) {
                    echo "<h2 style='color : red'>" . esc(session()->getFlashdata('error_popup')) . "</h2>";
                }
            ?>
            <h1>Employee Details</h1>
            <br>

            <a href="<?= site_url('employee-add') ?>" class="btn btn-primary">Add Employee</a>
        </div>

              

        <div class="data">
            <!-- <table class="t_data">
                <thead class="thead-light">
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
                <?php foreach ($employee1 as $row): ?>
                    <tr>
                        <td><?= esc($row['id']) ?></td>
                        <td><?= esc($row['name']) ?></td>
                        <td><?= esc($row['email']) ?></td>
                        <td><?= esc($row['phone']) ?></td>
                        <td><?= esc($row['deignation']) ?></td>
                        <td><?= esc($row['salary']) ?></td>
                        <td><?= esc($row['access_level']) ?></td>
                        <td><?= esc($row['status']) ?></td>
                        <td><?= esc($row['created_at']) ?></td>
                        <td>
                            <a id="edit2" href="<?= site_url('employee-edit/' . $row['id']) ?>" class="btn btn-success">Edit</a>
                            <a id="delete2" onclick="return confirm('Are You Sure to Delete this record')" href="<?= site_url('employee-delete/' . $row['id']) ?>" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            
        </div> -->

            <div class="border rounded-3 overflow-auto">
                <table class="table table-striped mb-0">
                <thead class="thead-light">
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
                    <?php foreach ($employee1 as $row): ?>
                    <tr>
                        <td><?= esc($row['id']) ?></td>
                        <td><?= esc($row['name']) ?></td>
                        <td><?= esc($row['email']) ?></td>
                        <td><?= esc($row['phone']) ?></td>
                        <td><?= esc($row['deignation']) ?></td>
                        <td><?= esc($row['salary']) ?></td>
                        <td><?= esc($row['access_level']) ?></td>
                        <td><?= esc($row['status']) ?></td>
                        <td><?= esc($row['created_at']) ?></td>
                        <td>
                            <a id="edit2" href="<?= site_url('employee-edit/' . $row['id']) ?>" class="btn btn-success">Edit</a>
                            <a id="delete2" onclick="return confirm('Are You Sure to Delete this record')" href="<?= site_url('employee-delete/' . $row['id']) ?>" class="btn btn-danger">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
  </table>
    </div>
</body>
</html>
