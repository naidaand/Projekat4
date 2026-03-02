<?php require 'read.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>PHP MySQL Backend</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Dodaj korisnika</h2>

<form action="create.php" method="POST" class="row g-3">
    <div class="col-md-4">
        <input type="text" name="ime" class="form-control" placeholder="Ime" required>
    </div>
    <div class="col-md-4">
        <input type="text" name="prezime" class="form-control" placeholder="Prezime" required>
    </div>
    <div class="col-md-4">
        <input type="email" name="email" class="form-control" placeholder="Email" required>
    </div>
    <div class="col-12">
        <button class="btn btn-primary">Dodaj</button>
    </div>
</form>

<hr>

<h2>Lista korisnika</h2>

<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>Ime</th>
        <th>Prezime</th>
        <th>Email</th>
        <th>Akcije</th>
    </tr>

    <?php foreach($users as $user): ?>
    <tr>
        <td><?= $user['id'] ?></td>
        <td><?= $user['ime'] ?></td>
        <td><?= $user['prezime'] ?></td>
        <td><?= $user['email'] ?></td>
        <td>
            <a href="update.php?id=<?= $user['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="delete.php?id=<?= $user['id'] ?>" class="btn btn-danger btn-sm"
               onclick="return confirm('Da li ste sigurni?')">Delete</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>