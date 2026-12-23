<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container py-4 py-md-5" style="max-width: 720px;">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 px-3 px-sm-4">
                <h1 class="h4 mb-0 fw-semibold">Update Employee Details</h1>
            </div>
            <div class="card-body p-3 p-sm-4">

                <?php $errors = session()->getFlashdata('errors') ?? []; ?>
                <?php if (! empty($errors)): ?>
                    <div class="alert alert-danger" role="alert">
                        <ul class="mb-0">
                            <?php foreach ($errors as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('employee-update/' . $employee['id']) ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" id="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" name="name" value="<?= esc($employee['name']) ?>" placeholder="Enter full name" required>
                            <?php if (isset($errors['name'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['name']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" name="email" value="<?= esc($employee['email']) ?>" placeholder="Enter email address" required>
                            <?php if (isset($errors['email'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['email']) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="phone" class="form-label">Phone Number</label>
                            <input type="tel" id="phone" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" name="phone" value="<?= esc($employee['phone']) ?>" placeholder="Enter 10-digit phone number" maxlength="10" required>
                            <?php if (isset($errors['phone'])): ?>
                                <div class="invalid-feedback"><?= esc($errors['phone']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="deignation" class="form-label">Designation</label>
                            <select id="deignation" name="deignation" class="form-select" aria-label="Designation">
                                <option value="Manager" <?= old('deigation') === 'manager' ? 'selected' : '' ?>>Manager</option>
                                <option value="HR" <?= old('deignation') === 'HR' ? 'selected' : '' ?>>HR</option>
                                <option value="Junior Developer" <?= old('deignation') === 'Junior Developer' ? 'selected' : '' ?>>Junior Developer</option>
                                <option value="Tester" <?= old('deignation') === 'Tester' ? 'selected' : '' ?>>Tester</option>
                                <option value="Team Lead" <?= old('deignation') === 'Team Lead' ? 'selected' : '' ?>>Team Lead</option>
                                <option value="Senior Developer" <?= old('deignation') === 'Senior Developer' ? 'selected' : '' ?>>Senior Developer</option>

                                <option value="Intern" <?= old('deignation') === 'Intern' ? 'selected' : '' ?>>Intern</option>

                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="salary" class="form-label">Salary</label>
                            <input type="number" id="salary" min="0" step="any" inputmode="decimal" class="form-control" name="salary" value="<?= esc($employee['salary']) ?>" placeholder="Enter salary" required>
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="access_level" class="form-label">Access Level</label>
                            <select id="access_level" name="access_level" class="form-select" aria-label="Access level">
                                <option value="admin" <?= $employee['access_level'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                <option value="manager" <?= $employee['access_level'] === 'manager' ? 'selected' : '' ?>>Manager</option>
                                <option value="employee" <?= $employee['access_level'] === 'employee' ? 'selected' : '' ?>>Employee</option>
                            </select>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-md-6">
                            <label for="status" class="form-label">Status</label>
                            <select id="status" name="status" class="form-select" aria-label="Status">
                                <option value="active" <?= $employee['status'] === 'active' ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $employee['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <button type="submit" class="btn btn-primary">Update Data</button>
                        <a href="<?= base_url('employee') ?>" class="btn btn-outline-secondary">Back</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
