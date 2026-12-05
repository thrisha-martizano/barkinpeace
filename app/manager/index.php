
<?php
require_once '../../config/config.php';

requireRole('manager');

// Record manager activity
logActivity(
    $pdo,
    $_SESSION['user_id'],
    $_SESSION['user_email'],
    'view_manager_dashboard'
);

// Determine current section
$section = $_GET['section'] ?? 'owners';
$action = $_GET['action'] ?? '';

// ---DOG OWNERS ---

// Fetch Dog Owners
if ($section === 'owners') {
    $stmt = $pdo->query("
        SELECT *
        FROM pet_owners
        ORDER BY owner_id DESC
    ");

    $owners = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Create Dog Owner
if ($section === 'owners' && $action === 'create') {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $firstName = trim($_POST['owner_first_name'] ?? '');
        $lastName = trim($_POST['owner_last_name'] ?? '');
        $contact = trim($_POST['owner_contact_number'] ?? '');
        $address = trim($_POST['owner_address'] ?? '');

        if ($firstName !== '' && $lastName !== '') {
            $stmt = $pdo->prepare("
                INSERT INTO pet_owners (
                    owner_first_name,
                    owner_last_name,
                    owner_contact_number,
                    owner_address
                )
                VALUES (?, ?, ?, ?)
            ");

            $stmt->execute([
                $firstName,
                $lastName,
                $contact,
                $address
            ]);

            $_SESSION['alert'] = 'Dog Owner Saved Successfully';

            header("Location: index.php?section=owners");
            exit;
        }
    }
}

// Update Dog Owner
if ($section === 'owners' && $action === 'update') {
    $ownerId = (int)($_GET['id'] ?? 0);

    $stmt = $pdo->prepare("
        SELECT *
        FROM pet_owners
        WHERE owner_id = ?
    ");

    $stmt->execute([$ownerId]);
    $owner = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$owner) {
        $_SESSION['alert'] = 'Dog Owner not found';
        header("Location: index.php?section=owners");
        exit;
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $firstName = trim($_POST['owner_first_name'] ?? '');
        $lastName = trim($_POST['owner_last_name'] ?? '');
        $contact = trim($_POST['owner_contact_number'] ?? '');
        $address = trim($_POST['owner_address'] ?? '');

        if ($firstName !== '' && $lastName !== '') {
            $stmt = $pdo->prepare("
                UPDATE pet_owners
                SET
                    owner_first_name = ?,
                    owner_last_name = ?,
                    owner_contact_number = ?,
                    owner_address = ?
                WHERE owner_id = ?
            ");

            $stmt->execute([
                $firstName,
                $lastName,
                $contact,
                $address,
                $ownerId
            ]);

            $_SESSION['alert'] = 'Dog Owner Updated Successfully';

            header("Location: index.php?section=owners");
            exit;
        }
    }
}

// DOGS----------------------------------

// Fetch Dogs
if ($section === 'dogs') {
    $stmt = $pdo->query("
        SELECT
            dogs.*,
            pet_owners.owner_first_name,
            pet_owners.owner_last_name
        FROM dogs
        INNER JOIN pet_owners
            ON dogs.owner_id = pet_owners.owner_id
        ORDER BY dogs.dog_id DESC
    ");

    $dogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch owners for the dog form
    $stmt = $pdo->query("
        SELECT *
        FROM pet_owners
        ORDER BY owner_last_name, owner_first_name
    ");

    $owners = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Create Dog
if ($section === 'dogs' && $action === 'create') {
    // Fetch owners for the dropdown
    $stmt = $pdo->query("
        SELECT *
        FROM pet_owners
        ORDER BY owner_last_name, owner_first_name
    ");

    $owners = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $ownerId = (int)($_POST['owner_id'] ?? 0);
        $dogName = trim($_POST['dog_name'] ?? '');
        $breed = trim($_POST['dog_breed'] ?? '');
        $gender = $_POST['dog_gender'] ?? '';
        $dob = $_POST['dog_date_of_birth'] ?: null;

        if (
            $ownerId > 0 &&
            $dogName !== '' &&
            in_array($gender, ['Male', 'Female'], true)
        ) {
            $stmt = $pdo->prepare("
                INSERT INTO dogs (
                    owner_id,
                    dog_name,
                    dog_breed,
                    dog_gender,
                    dog_date_of_birth
                )
                VALUES (?, ?, ?, ?, ?)
            ");

            $stmt->execute([
                $ownerId,
                $dogName,
                $breed,
                $gender,
                $dob
            ]);

            $_SESSION['alert'] = 'Dog Saved Successfully';

            header("Location: index.php?section=dogs");
            exit;
        }
    }
}

// Update Dog
if ($section === 'dogs' && $action === 'update') {
    $dogId = (int)($_GET['id'] ?? 0);

    $stmt = $pdo->prepare("
        SELECT *
        FROM dogs
        WHERE dog_id = ?
    ");

    $stmt->execute([$dogId]);
    $dog = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$dog) {
        $_SESSION['alert'] = 'Dog not found';
        header("Location: index.php?section=dogs");
        exit;
    }

    $stmt = $pdo->query("
        SELECT *
        FROM pet_owners
        ORDER BY owner_last_name, owner_first_name
    ");

    $owners = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $ownerId = (int)($_POST['owner_id'] ?? 0);
        $dogName = trim($_POST['dog_name'] ?? '');
        $breed = trim($_POST['dog_breed'] ?? '');
        $gender = $_POST['dog_gender'] ?? '';
        $dob = $_POST['dog_date_of_birth'] ?: null;

        if (
            $ownerId > 0 &&
            $dogName !== '' &&
            in_array($gender, ['Male', 'Female'], true)
        ) {
            $stmt = $pdo->prepare("
                UPDATE dogs
                SET
                    owner_id = ?,
                    dog_name = ?,
                    dog_breed = ?,
                    dog_gender = ?,
                    dog_date_of_birth = ?
                WHERE dog_id = ?
            ");

            $stmt->execute([
                $ownerId,
                $dogName,
                $breed,
                $gender,
                $dob,
                $dogId
            ]);

            $_SESSION['alert'] = 'Dog Updated Successfully';

            header("Location: index.php?section=dogs");
            exit;
        }
    }
}


//BURIAL PLOTS----------------------------------

// Fetch Burial Plots
if ($section === 'plots') {
    $stmt = $pdo->query("
        SELECT
            burial_plots.*,
            cemetery_sections.section_name
        FROM burial_plots
        INNER JOIN cemetery_sections
            ON burial_plots.section_id = cemetery_sections.section_id
        ORDER BY cemetery_sections.section_name, burial_plots.plot_number
    ");

    $plots = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// BURIAL RECORDS----------------------------------

// Fetch Burial Records
if ($section === 'burials') {
    $stmt = $pdo->query("
        SELECT
            burial_records.*,
            dogs.dog_name,
            pet_owners.owner_first_name,
            pet_owners.owner_last_name,
            burial_plots.plot_number,
            cemetery_sections.section_name
        FROM burial_records
        INNER JOIN dogs
            ON burial_records.dog_id = dogs.dog_id
        INNER JOIN pet_owners
            ON dogs.owner_id = pet_owners.owner_id
        INNER JOIN burial_plots
            ON burial_records.plot_id = burial_plots.plot_id
        INNER JOIN cemetery_sections
            ON burial_plots.section_id = cemetery_sections.section_id
        ORDER BY burial_records.burial_id DESC
    ");

    $burials = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch dogs for the burial form
    $stmt = $pdo->query("
        SELECT
            dogs.dog_id,
            dogs.dog_name,
            pet_owners.owner_first_name,
            pet_owners.owner_last_name
        FROM dogs
        INNER JOIN pet_owners
            ON dogs.owner_id = pet_owners.owner_id
        ORDER BY dogs.dog_name
    ");

    $dogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch available plots
    $stmt = $pdo->query("
        SELECT
            burial_plots.plot_id,
            burial_plots.plot_number,
            cemetery_sections.section_name
        FROM burial_plots
        INNER JOIN cemetery_sections
            ON burial_plots.section_id = cemetery_sections.section_id
        WHERE burial_plots.plot_status = 'Available'
        ORDER BY cemetery_sections.section_name, burial_plots.plot_number
    ");

    $plots = $stmt->fetchAll(PDO::FETCH_ASSOC);
}


// Create Burial Record
if ($section === 'burials' && $action === 'create') {
    // Fetch dogs
    $stmt = $pdo->query("
        SELECT
            dogs.dog_id,
            dogs.dog_name,
            pet_owners.owner_first_name,
            pet_owners.owner_last_name
        FROM dogs
        INNER JOIN pet_owners
            ON dogs.owner_id = pet_owners.owner_id
        ORDER BY dogs.dog_name
    ");

    $dogs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch available plots
    $stmt = $pdo->query("
        SELECT
            burial_plots.plot_id,
            burial_plots.plot_number,
            cemetery_sections.section_name
        FROM burial_plots
        INNER JOIN cemetery_sections
            ON burial_plots.section_id = cemetery_sections.section_id
        WHERE burial_plots.plot_status = 'Available'
        ORDER BY cemetery_sections.section_name, burial_plots.plot_number
    ");

    $plots = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $dogId = (int)($_POST['dog_id'] ?? 0);
        $plotId = (int)($_POST['plot_id'] ?? 0);
        $burialDate = $_POST['burial_date'] ?? '';

        if ($dogId > 0 && $plotId > 0 && $burialDate !== '') {
            try {
                $pdo->beginTransaction();

                // Check if dog already has a burial record
                $stmt = $pdo->prepare("
                    SELECT burial_id
                    FROM burial_records
                    WHERE dog_id = ?
                    LIMIT 1
                ");

                $stmt->execute([$dogId]);
                $existingBurial = $stmt->fetch();

                // Check if plot is available
                $stmt = $pdo->prepare("
                    SELECT plot_id
                    FROM burial_plots
                    WHERE plot_id = ?
                    AND plot_status = 'Available'
                    FOR UPDATE
                ");

                $stmt->execute([$plotId]);
                $availablePlot = $stmt->fetch();

                if ($existingBurial) {
                    throw new Exception('This dog already has a burial record.');
                }

                if (!$availablePlot) {
                    throw new Exception('This burial plot is no longer available.');
                }

                // Create burial record
                $stmt = $pdo->prepare("
                    INSERT INTO burial_records (
                        dog_id,
                        plot_id,
                        burial_date,
                        burial_status
                    )
                    VALUES (?, ?, ?, 'Scheduled')
                ");

                $stmt->execute([
                    $dogId,
                    $plotId,
                    $burialDate
                ]);

                // Reserve the selected plot
                $stmt = $pdo->prepare("
                    UPDATE burial_plots
                    SET plot_status = 'Reserved'
                    WHERE plot_id = ?
                ");

                $stmt->execute([$plotId]);

                $pdo->commit();

                $_SESSION['alert'] = 'Burial Record Saved Successfully';

            } catch (Exception $e) {
                if ($pdo->inTransaction()) {
                    $pdo->rollBack();
                }

                $_SESSION['alert'] = $e->getMessage();
            }

            header("Location: index.php?section=burials");
            exit;
        }
    }
}

// Complete Burial
if ($section === 'burials' && $action === 'complete') {
    $burialId = (int)($_GET['id'] ?? 0);

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("
            SELECT plot_id, burial_status
            FROM burial_records
            WHERE burial_id = ?
            FOR UPDATE
        ");

        $stmt->execute([$burialId]);
        $burial = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$burial || $burial['burial_status'] !== 'Scheduled') {
            throw new Exception('Burial record cannot be completed.');
        }

        // Update burial status
        $stmt = $pdo->prepare("
            UPDATE burial_records
            SET burial_status = 'Completed'
            WHERE burial_id = ?
        ");

        $stmt->execute([$burialId]);

        // Mark plot as occupied
        $stmt = $pdo->prepare("
            UPDATE burial_plots
            SET plot_status = 'Occupied'
            WHERE plot_id = ?
        ");

        $stmt->execute([$burial['plot_id']]);

        $pdo->commit();

        $_SESSION['alert'] = 'Burial Completed Successfully';

    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }

        $_SESSION['alert'] = $e->getMessage();
    }

    header("Location: index.php?section=burials");
    exit;
}


// MEMORIALS ----------------------------------


if ($section === 'memorials') {
    $stmt = $pdo->query("
        SELECT
            memorials.*,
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
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paw-nderland Manager</title>
</head>

<body>

    <h1>BarkInPeace</h1>
    <h2>Manager Dashboard</h2>

    <nav>
        <a href="index.php?section=owners">Dog Owners</a> |
        <a href="index.php?section=dogs">Dogs</a> |
        <a href="index.php?section=plots">Burial Plots</a> |
        <a href="index.php?section=burials">Burial Records</a> |
        <a href="index.php?section=memorials">Memorials</a>
    </nav>

    <hr>
    <!-- DOG OWNERS -->
    <?php if ($section === 'owners'): ?>

        <h2>Dog Owners</h2>
        <p>
            <a href="index.php?section=owners&action=create">
                Add Dog Owner
            </a>
        </p>

        <?php if ($action === 'create'): ?>
            <h3>Add Dog Owner</h3>

            <form method="POST">
                <p>
                    <label>First Name</label><br>
                    <input type="text" name="owner_first_name" required>
                </p>

                <p>
                    <label>Last Name</label><br>
                    <input type="text" name="owner_last_name" required>
                </p>

                <p>
                    <label>Contact Number</label><br>
                    <input type="text" name="owner_contact_number">
                </p>

                <p>
                    <label>Address</label><br>
                    <textarea name="owner_address"></textarea>
                </p>

                <button type="submit">Save</button>
                <a href="index.php?section=owners">Cancel</a>
            </form>

        <?php elseif ($action === 'update' && isset($owner)): ?>

            <h3>Update Dog Owner</h3>
            <form method="POST">
                <p>
                    <label>First Name</label><br>
                    <input type="text"
                        name="owner_first_name"
                        value="<?= htmlspecialchars($owner['owner_first_name']) ?>"
                        required>
                </p>

                <p>
                    <label>Last Name</label><br>
                    <input type="text"
                        name="owner_last_name"
                        value="<?= htmlspecialchars($owner['owner_last_name']) ?>"
                        required>
                </p>

                <p>
                    <label>Contact Number</label><br>
                    <input type="text"
                        name="owner_contact_number"
                        value="<?= htmlspecialchars($owner['owner_contact_number'] ?? '') ?>">
                </p>

                <p>
                    <label>Address</label><br>
                    <textarea name="owner_address"><?= htmlspecialchars($owner['owner_address'] ?? '') ?></textarea>
                </p>

                <button type="submit">Update</button>
                <a href="index.php?section=owners">Cancel</a>
            </form>

        <?php else: ?>

            <table cellpadding="5">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Contact Number</th>
                        <th>Address</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($owners as $owner): ?>
                        <tr>
                            <td><?= htmlspecialchars($owner['owner_id']) ?></td>
                            <td><?= htmlspecialchars($owner['owner_first_name']) ?></td>
                            <td><?= htmlspecialchars($owner['owner_last_name']) ?></td>
                            <td><?= htmlspecialchars($owner['owner_contact_number'] ?? '') ?></td>
                            <td><?= htmlspecialchars($owner['owner_address'] ?? '') ?></td>
                            <td>
                                <a href="index.php?section=owners&action=update&id=<?= $owner['owner_id'] ?>">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>

    <?php endif; ?>


    <!-- DOGS -->
    <?php if ($section === 'dogs'): ?>

        <h2>Dogs</h2>

        <p>
            <a href="index.php?section=dogs&action=create">
                Register Dog
            </a>
        </p>

        <?php if ($action === 'create'): ?>

            <h3>Register Dog</h3>

            <form method="POST">

                <p>
                    <label>Dog Owner</label><br>
                    <select name="owner_id" required>
                        <option value="">-- Select Owner --</option>

                        <?php foreach ($owners as $owner): ?>
                            <option value="<?= $owner['owner_id'] ?>">
                                <?= htmlspecialchars(
                                    $owner['owner_first_name'] . ' ' .
                                    $owner['owner_last_name']
                                ) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </p>

                <p>
                    <label>Dog Name</label><br>
                    <input type="text" name="dog_name" required>
                </p>

                <p>
                    <label>Breed</label><br>
                    <input type="text" name="dog_breed">
                </p>

                <p>
                    <label>Gender</label><br>
                    <select name="dog_gender" required>
                        <option value="">-- Select Gender --</option>
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </p>

                <p>
                    <label>Date of Birth</label><br>
                    <input type="date" name="dog_date_of_birth">
                </p>

                <button type="submit">Save</button>
                <a href="index.php?section=dogs">Cancel</a>

            </form>

        <?php elseif ($action === 'update' && isset($dog)): ?>

            <h3>Update Dog Information</h3>

            <form method="POST">

                <p>
                    <label>Dog Owner</label><br>
                    <select name="owner_id" required>
                        <?php foreach ($owners as $owner): ?>
                            <option
                                value="<?= $owner['owner_id'] ?>"
                                <?= $owner['owner_id'] == $dog['owner_id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars(
                                    $owner['owner_first_name'] . ' ' .
                                    $owner['owner_last_name']
                                ) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </p>

                <p>
                    <label>Dog Name</label><br>
                    <input type="text"
                        name="dog_name"
                        value="<?= htmlspecialchars($dog['dog_name']) ?>"
                        required>
                </p>

                <p>
                    <label>Breed</label><br>
                    <input type="text"
                        name="dog_breed"
                        value="<?= htmlspecialchars($dog['dog_breed'] ?? '') ?>">
                </p>

                <p>
                    <label>Gender</label><br>
                    <select name="dog_gender" required>
                        <option value="Male" <?= $dog['dog_gender'] === 'Male' ? 'selected' : '' ?>>Male</option>
                        <option value="Female" <?= $dog['dog_gender'] === 'Female' ? 'selected' : '' ?>>Female</option>
                    </select>
                </p>

                <p>
                    <label>Date of Birth</label><br>
                    <input type="date"
                        name="dog_date_of_birth"
                        value="<?= htmlspecialchars($dog['dog_date_of_birth'] ?? '') ?>">
                </p>

                <button type="submit">Update</button>
                <a href="index.php?section=dogs">Cancel</a>

            </form>

        <?php else: ?>

            <table cellpadding="5">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Dog Name</th>
                        <th>Breed</th>
                        <th>Gender</th>
                        <th>Owner</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($dogs as $dog): ?>
                        <tr>
                            <td><?= htmlspecialchars($dog['dog_id']) ?></td>
                            <td><?= htmlspecialchars($dog['dog_name']) ?></td>
                            <td><?= htmlspecialchars($dog['dog_breed'] ?? '') ?></td>
                            <td><?= htmlspecialchars($dog['dog_gender']) ?></td>
                            <td>
                                <?= htmlspecialchars(
                                    $dog['owner_first_name'] . ' ' .
                                    $dog['owner_last_name']
                                ) ?>
                            </td>
                            <td>
                                <a href="index.php?section=dogs&action=update&id=<?= $dog['dog_id'] ?>">Edit</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

        <?php endif; ?>

    <?php endif; ?>


    <!-- BURIAL PLOTS -->
    <?php if ($section === 'plots'): ?>

        <h2>Burial Plots</h2>

        <table cellpadding="5">
            <thead>
                <tr>
                    <th>Plot ID</th>
                    <th>Section</th>
                    <th>Plot Number</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($plots as $plot): ?>
                    <tr>
                        <td><?= htmlspecialchars($plot['plot_id']) ?></td>
                        <td><?= htmlspecialchars($plot['section_name']) ?></td>
                        <td><?= htmlspecialchars($plot['plot_number']) ?></td>
                        <td><?= htmlspecialchars($plot['plot_status']) ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>


    <!-- BURIAL RECORDS -->
    <?php if ($section === 'burials'): ?>

        <h2>Burial Records</h2>

        <p>
            <a href="index.php?section=burials&action=create">
                Register Burial
            </a>
        </p>

        <?php if ($action === 'create'): ?>

            <h3>Register a Burial</h3>

            <form method="POST">

                <p>
                    <label>Select Dog</label><br>
                    <select name="dog_id" required>
                        <option value="">-- Select Dog --</option>

                        <?php foreach ($dogs as $dog): ?>
                            <option value="<?= $dog['dog_id'] ?>">
                                <?= htmlspecialchars(
                                    $dog['dog_name'] . ' - ' .
                                    $dog['owner_first_name'] . ' ' .
                                    $dog['owner_last_name']
                                ) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </p>

                <p>
                    <label>Available Burial Plot</label><br>
                    <select name="plot_id" required>
                        <option value="">-- Select Plot --</option>

                        <?php foreach ($plots as $plot): ?>
                            <option value="<?= $plot['plot_id'] ?>">
                                <?= htmlspecialchars(
                                    $plot['section_name'] . ' - ' .
                                    $plot['plot_number']
                                ) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </p>

                <p>
                    <label>Burial Date</label><br>
                    <input type="date" name="burial_date" required>
                </p>

                <button type="submit">Save Burial Record</button>
                <a href="index.php?section=burials">Cancel</a>

            </form>

        <?php endif; ?>

        <h3>Burial Records List</h3>

        <table cellpadding="5">
            <thead>
                <tr>
                    <th>Burial ID</th>
                    <th>Dog Name</th>
                    <th>Owner</th>
                    <th>Section</th>
                    <th>Plot Number</th>
                    <th>Burial Date</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($burials as $burial): ?>
                    <tr>
                        <td><?= htmlspecialchars($burial['burial_id']) ?></td>
                        <td><?= htmlspecialchars($burial['dog_name']) ?></td>
                        <td>
                            <?= htmlspecialchars(
                                $burial['owner_first_name'] . ' ' .
                                $burial['owner_last_name']
                            ) ?>
                        </td>
                        <td><?= htmlspecialchars($burial['section_name']) ?></td>
                        <td><?= htmlspecialchars($burial['plot_number']) ?></td>
                        <td><?= htmlspecialchars($burial['burial_date']) ?></td>
                        <td><?= htmlspecialchars($burial['burial_status']) ?></td>
                        <td>
                            <?php if ($burial['burial_status'] === 'Scheduled'): ?>
                                <a
                                    href="index.php?section=burials&action=complete&id=<?= $burial['burial_id'] ?>"
                                    onclick="return confirm('Mark this burial as completed?');">
                                    Complete Burial
                                </a>
                            <?php else: ?>
                                Completed
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>


    <!-- MEMORIALS -->
    <?php if ($section === 'memorials'): ?>

        <h2>Dog Memorials</h2>

        <table cellpadding="5">
            <thead>
                <tr>
                    <th>Memorial ID</th>
                    <th>Dog Name</th>
                    <th>Burial Date</th>
                    <th>Memorial Message</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($memorials as $memorial): ?>
                    <tr>
                        <td><?= htmlspecialchars($memorial['memorial_id']) ?></td>
                        <td><?= htmlspecialchars($memorial['dog_name']) ?></td>
                        <td><?= htmlspecialchars($memorial['burial_date']) ?></td>
                        <td><?= htmlspecialchars($memorial['memorial_message'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    <?php endif; ?>


    <hr>

    <p>
        <a href="../auth/signout.php">Logout</a>
    </p>

    <?php if (isset($_SESSION['alert'])): ?>
        <script>
            alert(<?= json_encode($_SESSION['alert']) ?>);
        </script>

        <?php unset($_SESSION['alert']); ?>
    <?php endif; ?>

</body>
</html>
