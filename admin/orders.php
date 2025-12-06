<?php
$adminTitle = "Orders";
$activePage = "orders";
require 'admin_header.php';
require_once '../db.php';

$sql = "SELECT o.*, u.name AS user_name, u.email 
        FROM orders o
        LEFT JOIN users u ON o.user_id = u.id
        ORDER BY o.id DESC";
$result = mysqli_query($conn, $sql);
?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">All Orders</h5>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
                <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Customer</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th class="text-end">Actions</th>
                </tr>
                </thead>
                <tbody>
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td>
                            <?php echo htmlspecialchars($row['full_name'] ?: $row['user_name']); ?><br>
                            <small class="text-muted"><?php echo htmlspecialchars($row['email']); ?></small>
                        </td>
                        <td>$<?php echo number_format($row['total'], 2); ?></td>
                        <td>
                            <span class="badge bg-<?php
                                switch ($row['status']) {
                                    case 'Completed': echo 'success'; break;
                                    case 'Shipped':   echo 'info'; break;
                                    case 'Cancelled': echo 'danger'; break;
                                    default:          echo 'warning';
                                }
                            ?>">
                                <?php echo htmlspecialchars($row['status']); ?>
                            </span>
                        </td>
                        <td><?php echo $row['created_at']; ?></td>
                        <td class="text-end">
                            <a href="order_view.php?id=<?php echo $row['id']; ?>"
                               class="btn btn-sm btn-outline-secondary">View</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require 'admin_footer.php'; ?>
