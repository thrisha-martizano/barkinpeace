
<?php


require_once '../../config/config.php';

// Only admin users can access this page
requireRole('admin');


logActivity(
    $pdo,
    $_SESSION['user_id'],
    $_SESSION['user_email'],
    'view_activity_logs'
);

$stmt = $pdo->query("
    SELECT
        activity_log_id,
        user_id,
        user_email,
        activity_log_action,
        activity_log_status,
        activity_log_ip_address,
        activity_log_user_agent,
        activity_log_created_at

    FROM activity_logs

    ORDER BY activity_log_created_at DESC
");

$activities = $stmt->fetchAll(PDO::FETCH_ASSOC);
$totalActivities = count($activities);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BarkInPeace | Admin Dashboard</title>
</head>
<body>

    <header>
        <div>
            <h1>BarkInPeace</h1>
            <p>Dog Cemetery and Memorial Management System</p>
        </div>
        <a
            href="../auth/signout.php" class="logout">
            Logout
        </a>
    </header>
    <main class="container">

        <section class="welcome">
            <h2>Admin Dashboard</h2>
            <p>
                Welcome, <?= htmlspecialchars($_SESSION['user_email']) ?>!
                Manage and monitor BarkInPeace system activities.
            </p>

        </section>

    <section class="summary">
         <h3>Total Recorded Activities</h3>
            <h2> <?= htmlspecialchars((string) $totalActivities) ?> </h2>
    </section>

        <section class="table-container">
            <h3>System Activity Logs</h3>

            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User ID</th>
                        <th>Email</th>
                        <th>Action</th>
                        <th>Status</th>
                        <th>IP Address</th>
                        <th>User Agent</th>
                        <th>Date & Time</th>
                    </tr>
                </thead>

                <tbody>

                    <?php if (!empty($activities)): ?>
                        <?php foreach ($activities as $activity): ?>

                            <tr>
                                <td>
                                    <?= htmlspecialchars(
                                        (string) $activity['activity_log_id']
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        (string) ($activity['user_id'] ?? 'N/A')
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $activity['user_email'] ?? 'N/A'
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $activity['activity_log_action']
                                    ) ?>
                                </td>

                                <td>

                                    <?php if (
                                        $activity['activity_log_status'] === 'success'
                                    ): ?>

                                        <span class="success">
                                            Success
                                        </span>

                                    <?php else: ?>

                                        <span class="failed">
                                            Failed
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $activity['activity_log_ip_address'] ?? 'N/A'
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $activity['activity_log_user_agent'] ?? 'N/A'
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $activity['activity_log_created_at']
                                    ) ?>
                                </td>
                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="8" class="empty">
                                No activity records found.
                            </td>
                        </tr>

                    <?php endif; ?>

                </tbody>
            </table>
        </section>
    </main>
    
</body>
</html>
