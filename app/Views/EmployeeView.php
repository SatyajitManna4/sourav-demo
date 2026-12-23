<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container-xl py-4 py-md-5">
        <?php if (session()->getFlashdata('status')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('status')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('update_status')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('update_status')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('delete_status')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('delete_status')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error_popup')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= esc(session()->getFlashdata('error_popup')) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2">
                <h1 class="h4 mb-0 fw-semibold">Employee Details</h1>
                <a href="<?= site_url('employee-add') ?>" class="btn btn-primary">Add Employee</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0 text-nowrap">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th>Designation</th>
                                <th>Salary</th>
                                <th>Access Level</th>
                                <th>Status</th>
                                <th>Created At</th>
                                <th>Updated At</th>
                                <th class="pe-3 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (! empty($employee1)): ?>
                                <?php foreach ($employee1 as $row): ?>
                                    <tr>
                                        <td class="ps-3"><?= esc($row['id']) ?></td>
                                        <td class="fw-medium"><?= esc($row['name']) ?></td>
                                        <td><?= esc($row['email']) ?></td>
                                        <td><?= esc($row['phone']) ?></td>
                                        <td><?= esc($row['deignation']) ?></td>
                                        <td><?= esc($row['salary']) ?></td>
                                        <td>
                                            <span class="badge text-bg-secondary text-capitalize"><?= esc($row['access_level']) ?></span>
                                        </td>
                                        <td>
                                            <?php $isActive = strtolower((string) $row['status']) === 'active'; ?>
                                            <span class="badge <?= $isActive ? 'text-bg-success' : 'text-bg-danger' ?> text-capitalize">
                                                <?= esc($row['status']) ?>
                                            </span>
                                        </td>
                                        <td><?= esc($row['created_at']) ?></td>
                                        <td><?= esc($row['updated_at']) ?></td>
                                        <td class="pe-3 text-end">
                                            <div class="d-inline-flex gap-1">
                                                <a href="<?= site_url('employee-edit/' . $row['id']) ?>" class="btn btn-success btn-sm">Edit</a>
                                                <a onclick="return confirm('Are You Sure to Delete this record')" href="<?= site_url('employee-delete/' . $row['id']) ?>" class="btn btn-danger btn-sm">Delete</a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="11" class="text-center text-muted py-4">No employees found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
