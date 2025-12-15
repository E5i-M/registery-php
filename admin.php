<?php
require "auth.php";
requireAdmin();
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<h1>Panel administratora</h1>
<p>Tylko admin ma dostęp</p>
<?php 
//all users list
require "db.php";
$stmt = $pdo->query("SELECT id, login, role FROM users");
$users = $stmt->fetchAll();
?>

<table class="table table-striped">
    <thead>
    <tr>
        <th>ID</th>
        <th>Login</th>
        <th>Rola</th>
        <th>Akcja</th>
    </tr>
    </thead>
   

<?php
foreach ($users as $user) { ?>

     <tbody>
        <tr>
            <td><?php echo htmlspecialchars($user["id"]); ?></td>
            <td><?php echo htmlspecialchars($user["login"]); ?></td>
            <td><?php echo htmlspecialchars($user["role"]); ?></td>
            <td>
                <?php if ($user["role"] !== "admin"): ?>
                    <a href="promote.php?id=<?php echo $user["id"]; ?>" class="btn btn-primary btn-sm">Promuj na admina</a>
                <?php else: ?>
                    <span class="text-muted">Brak akcji</span>
                <?php endif; ?>
        </tr>
    </tbody>

<?php
}
?>
</table>