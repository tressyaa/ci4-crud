<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            
            <?php if(session()->getFlashdata('status')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('status'); ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card shadow">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Student Management</h4>
                    <form action="/students" method="get" class="d-flex">
                        <input type="text" name="keyword" class="form-control form-control-sm me-2" placeholder="Search students..." value="<?= $keyword ?? '' ?>">
                        <button type="submit" class="btn btn-light btn-sm">Search</button>
                    </form>
                </div>
                <div class="card-body">
                    
                    <form action="/students/store" method="post" class="row g-3 mb-4">
                        <div class="col-md-3">
                            <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                        </div>
                        <div class="col-md-3">
                            <input type="email" name="email" class="form-control" placeholder="Email Address" required>
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="phone" class="form-control" placeholder="Phone Number" required>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-success w-100">Add Student</button>
                        </div>
                    </form>

                    <hr>

                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Phone</th>
                                <th class="text-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($students): ?>
                                <?php foreach($students as $s): ?>
                                <tr>
                                    <td><?= $s['id'] ?></td>
                                    <td><?= $s['name'] ?></td>
                                    <td><?= $s['email'] ?></td>
                                    <td><?= $s['phone'] ?></td>
                                    <td class="text-center">
                                        <a href="/students/edit/<?= $s['id'] ?>" class="btn btn-info btn-sm text-white">Edit</a>
                                        <a href="/students/delete/<?= $s['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Move to trash?')">Delete</a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No students found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <div class="d-flex justify-content-end mt-3">
                        <?= $pager->links() ?>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>