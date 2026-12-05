
<?php
require_once '../../config/config.php';

requireRole('user');

// Record user activity
logActivity(
    $pdo,
    $_SESSION['user_id'],
    $_SESSION['user_email'],
    'view_user_dashboard'
);

// Fetch Dogs
$stmt = $pdo->query("
    SELECT
        dogs.dog_id,
        dogs.dog_name,
        dogs.dog_breed,
        dogs.dog_gender,
        pet_owners.owner_first_name,
        pet_owners.owner_last_name
    FROM dogs
    INNER JOIN pet_owners
        ON dogs.owner_id = pet_owners.owner_id
    ORDER BY dogs.dog_name
");

$dogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Burial Plots
$stmt = $pdo->query("
    SELECT
        burial_plots.plot_number,
        burial_plots.plot_status,
        cemetery_sections.section_name
    FROM burial_plots
    INNER JOIN cemetery_sections
        ON burial_plots.section_id = cemetery_sections.section_id
    ORDER BY cemetery_sections.section_name, burial_plots.plot_number
");

$plots = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Completed Burial Records
$stmt = $pdo->query("
    SELECT
        burial_records.burial_id,
        burial_records.burial_date,
        dogs.dog_name,
        burial_plots.plot_number,
        cemetery_sections.section_name
    FROM burial_records
    INNER JOIN dogs
        ON burial_records.dog_id = dogs.dog_id
    INNER JOIN burial_plots
        ON burial_records.plot_id = burial_plots.plot_id
    INNER JOIN cemetery_sections
        ON burial_plots.section_id = cemetery_sections.section_id
    WHERE burial_records.burial_status = 'Completed'
    ORDER BY burial_records.burial_date DESC
");

$burials = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch Dog Memorials
$stmt = $pdo->query("
    SELECT
        memorials.memorial_id,
        memorials.memorial_message,
        dogs.dog_name,
        burial_records.burial_date
    FROM memorials
    INNER JOIN burial_records
        ON memorials.burial_id = burial_records.burial_id
    INNER JOIN dogs
        ON burial_records.dog_id = dogs.dog_id
    ORDER BY memorials.memorial_id DESC
");

$memorials = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BarkInPeace | User Dashboard</title>
</head>

<body>

    <h1>Welcome to BarkInPeace!</h1>
    <p> Hello, <?= htmlspecialchars($_SESSION['user_username']) ?>! </p>

    <p>
        Welcome to the BarkInPeace Dog Cemetery Management System.
    </p>

    <hr>
    <h2>Registered Dogs</h2>
        <table cellpadding="5">
            <thead>
                <tr>
                    <th>Dog Name</th>
                    <th>Breed</th>
                    <th>Gender</th>
                    <th>Owner</th>
                </tr>
            </thead>

        <tbody>
            <?php foreach ($dogs as $dog): ?>
                <tr>
                    <td><?= htmlspecialchars($dog['dog_name']) ?></td>
                    <td><?= htmlspecialchars($dog['dog_breed'] ?? '') ?></td>
                    <td><?= htmlspecialchars($dog['dog_gender']) ?></td>
                    <td>
                        <?= htmlspecialchars(
                            $dog['owner_first_name'] . ' ' .
                            $dog['owner_last_name']
                        ) ?>
                    </td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($dogs)): ?>
                <tr>
                    <td colspan="4">No registered dogs found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <hr>
    <h2>Burial Plot Availability</h2>
    
    <table cellpadding="5">
        <thead>
            <tr>
                <th>Section</th>
                <th>Plot Number</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($plots as $plot): ?>
                <tr>
                    <td><?= htmlspecialchars($plot['section_name']) ?></td>
                    <td><?= htmlspecialchars($plot['plot_number']) ?></td>
                    <td><?= htmlspecialchars($plot['plot_status']) ?></td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($plots)): ?>
                <tr>
                    <td colspan="3">No burial plots available.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>


    <hr>
    <h2>Completed Burial Records</h2>

    <table cellpadding="5">
        <thead>
            <tr>
                <th>Burial ID</th>
                <th>Dog Name</th>
                <th>Section</th>
                <th>Plot Number</th>
                <th>Burial Date</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($burials as $burial): ?>
                <tr>
                    <td><?= htmlspecialchars($burial['burial_id']) ?></td>
                    <td><?= htmlspecialchars($burial['dog_name']) ?></td>
                    <td><?= htmlspecialchars($burial['section_name']) ?></td>
                    <td><?= htmlspecialchars($burial['plot_number']) ?></td>
                    <td><?= htmlspecialchars($burial['burial_date']) ?></td>
                </tr>
            <?php endforeach; ?>

            <?php if (empty($burials)): ?>
                <tr>
                    <td colspan="5">No completed burial records found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>


    <hr>
    <h2>Dog Memorials</h2>

    <?php foreach ($memorials as $memorial): ?>

        <div>
            <h3><?= htmlspecialchars($memorial['dog_name']) ?></h3>

            <p>
                <?= htmlspecialchars($memorial['memorial_message'] ?? '') ?>
            </p>

            <small>
                Burial Date:
                <?= htmlspecialchars($memorial['burial_date']) ?>
            </small>
        </div>

    <hr>

    <?php endforeach; ?>

    <?php if (empty($memorials)): ?>
        <p>No memorials available yet.</p>
    <?php endif; ?>
    
    <p>
        <a href="../auth/signout.php">Sign Out</a>
    </p>

</body>
</html>
