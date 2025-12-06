<?php
// admin/users.php – list all registered users

$adminTitle = "Users";
$activePage = "users";

require 'admin_header.php';
require_once '../db.php';

// Fetch all users
$result = mysqli_query($conn, "SELECT id, name, email, is_admin FROM users ORDER BY id DESC");
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Registered Users</h5>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                <tr>
                    <th style="width:70px;">ID</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th class="text-center">Role</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td class="text-center">
                            <?php if ($row['is_admin']): ?>
                                <span class="badge bg-primary">Admin</span>
                            <?php else: ?>
                                <span class="badge bg-secondary">User</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require 'admin_footer.php'; ?>
