<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header bg-info text-white">
            <h4>Edit Student</h4>
        </div>
        <div class="card-body">
            <form action="/students/update/<?= $student['id'] ?>" method="post">
                <div class="mb-3">
                    <label>Full Name</label>
                    <input type="text" name="name" class="form-control" value="<?= $student['name'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?= $student['email'] ?>" required>
                </div>
                <div class="mb-3">
                    <label>Phone Number</label>
                    <input type="text" name="phone" class="form-control" value="<?= $student['phone'] ?>" required>
                </div>
                <button type="submit" class="btn btn-primary">Update Student</button>
                <a href="/students" class="btn btn-secondary">Back</a>
            </form>
        </div>
    </div>
</div>
</body>
</html>s