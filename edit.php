<?php
require_once 'config.php';

$errors = [];
$record = null;
$formData = [
    'customer_name' => '',
    'vehicle_plate' => '',
    'rental_start' => '',
    'return_date' => '',
];

$rawId = ($_SERVER['REQUEST_METHOD'] === 'POST') ? ($_POST['id'] ?? '') : ($_GET['id'] ?? '');

if (is_string($rawId) && preg_match('/^[1-9]\d*$/', $rawId)) {
    $stmt = $pdo->prepare('SELECT * FROM `rentals` WHERE id = :id');
    $stmt->execute([':id' => (int)$rawId]);
    $record = $stmt->fetch() ?: null;
}

if ($record) {
    $formData = [
        'customer_name' => (string)$record['customer_name'],
        'vehicle_plate' => (string)$record['vehicle_plate'],
        'rental_start' => (string)$record['rental_start'],
        'return_date' => (string)$record['return_date'],
    ];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $isValidDate = static function (string $dateStr): bool {
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateStr)) { return false; }
        $parts = explode('-', $dateStr);
        return checkdate((int)$parts[1], (int)$parts[2], (int)$parts[0]);
    };
    $formData['customer_name'] = trim((string)($_POST['customer_name'] ?? ''));
    if ($formData['customer_name'] === '') {
        $errors[] = 'Customer Name is required.';
    } elseif (strlen($formData['customer_name']) > 100) {
        $errors[] = 'Customer Name must be 100 characters or fewer.';
    }
    $formData['vehicle_plate'] = trim((string)($_POST['vehicle_plate'] ?? ''));
    if ($formData['vehicle_plate'] === '') {
        $errors[] = 'Vehicle Plate is required.';
    } elseif (strlen($formData['vehicle_plate']) > 20) {
        $errors[] = 'Vehicle Plate must be 20 characters or fewer.';
    }
    $formData['rental_start'] = trim((string)($_POST['rental_start'] ?? ''));
    if ($formData['rental_start'] === '' || !$isValidDate($formData['rental_start'])) {
        $errors[] = 'Rental Start Date must be a valid calendar date (YYYY-MM-DD).';
    }
    $formData['return_date'] = trim((string)($_POST['return_date'] ?? ''));
    if ($formData['return_date'] === '' || !$isValidDate($formData['return_date'])) {
        $errors[] = 'Return Date must be a valid calendar date (YYYY-MM-DD).';
    } elseif ($isValidDate($formData['rental_start']) && $formData['return_date'] <= $formData['rental_start']) {
        $errors[] = 'Return Date must be strictly later than Rental Start Date.';
    }

        if (empty($errors)) {
            $updateStmt = $pdo->prepare('UPDATE `rentals` SET `customer_name` = :customer_name, `vehicle_plate` = :vehicle_plate, `rental_start` = :rental_start, `return_date` = :return_date WHERE id = :id');
            $updateStmt->execute([
            ':customer_name' => $formData['customer_name'],
            ':vehicle_plate' => $formData['vehicle_plate'],
            ':rental_start' => $formData['rental_start'],
            ':return_date' => $formData['return_date'],
                ':id' => (int)$record['id'],
            ]);
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Record | Vehicle Rental Information System</title>
    <style>
        /* Noche Orange Studio Embedded Theme (Standalone 8-File CRUD App) */
        :root {
            --bgCanvas: #F7F5F0;
            --surfaceCard: #FFFFFF;
            --surfaceApricot: #FFF1E6;
            --surfaceCharcoal: #171412;
            --inkPrimary: #171412;
            --inkSecondary: #4E453E;
            --inkInverse: #FAF7F2;
            --accentOrange: #F25C05;
            --accentOrangeDark: #C44300;
            --accentOrangeHover: #A33600;
            --accentCobalt: #1D4E89;
            --accentCobaltDeep: #143A68;
            --surfaceCobaltSoft: #EAF2FB;
            --borderSoft: #E2DACF;
            --dangerInk: #9F1D1D;
            --dangerBg: #FDECEC;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Manrope', 'Segoe UI', system-ui, sans-serif;
            background: var(--bgCanvas);
            color: var(--inkPrimary);
            line-height: 1.55;
        }
        .appTopBar {
            background: var(--surfaceCharcoal);
            color: var(--inkInverse);
            border-bottom: 4px solid var(--accentOrange);
            padding: 16px 20px;
        }
        .appTopInner {
            max-width: 1020px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
        }
        .appBrand {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .appBadge {
            display: inline-grid;
            place-items: center;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--surfaceCharcoal);
            border: 2px solid var(--accentOrange);
        }
        .appTitle {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }
        .appSubtitle {
            display: block;
            font-size: 0.78rem;
            color: #D7CFC6;
        }
        .hubBackLink {
            color: #FFAD75;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.88rem;
        }
        .hubBackLink:hover { text-decoration: underline; }
        .appMain {
            max-width: 1020px;
            margin: 28px auto 48px;
            padding: 0 20px;
        }
        .panelCard {
            background: var(--surfaceCard);
            border: 1px solid var(--borderSoft);
            border-radius: 16px;
            padding: 26px;
            box-shadow: 0 10px 26px rgba(23, 20, 18, 0.06);
        }
        .panelHeader {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }
        .panelHeading {
            margin: 0;
            font-size: 1.45rem;
            font-weight: 800;
        }
        .btnRow {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .btnPrimary, .btnSecondary, .btnDanger {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 10px 18px;
            border-radius: 9px;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            cursor: pointer;
            border: 2px solid transparent;
            transition: background-color 150ms ease, transform 140ms ease;
        }
        .btnPrimary {
            background: var(--accentOrangeDark);
            color: var(--inkInverse);
            border-color: var(--accentOrangeDark);
        }
        .btnPrimary:hover { background: var(--accentOrangeHover); border-color: var(--accentOrangeHover); }
        .btnSecondary {
            background: var(--surfaceCard);
            color: var(--accentCobaltDeep);
            border-color: var(--accentCobalt);
        }
        .btnSecondary:hover { background: var(--accentCobaltDeep); border-color: var(--accentCobaltDeep); color: var(--inkInverse); }
        .btnDanger {
            background: var(--dangerInk);
            color: #FFFFFF;
            border-color: var(--dangerInk);
        }
        .btnDanger:hover { background: #7D1414; border-color: #7D1414; }
        .tableWrap { overflow-x: auto; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.93rem;
        }
        th, td {
            text-align: left;
            padding: 12px 14px;
            border-bottom: 1px solid var(--borderSoft);
        }
        th {
            background: var(--surfaceApricot);
            color: var(--accentOrangeDark);
            font-weight: 800;
            font-size: 0.82rem;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }
        tr:hover td { background: #FCF9F5; }
        .actionLinks {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .actionLink {
            padding: 5px 10px;
            border-radius: 6px;
            background: var(--bgCanvas);
            color: var(--inkPrimary);
            text-decoration: none;
            font-weight: 700;
            font-size: 0.82rem;
            border: 1px solid var(--borderSoft);
        }
        .actionLink:hover { border-color: var(--accentOrange); color: var(--accentOrangeDark); }
        .actionLinkDelete { color: var(--dangerInk); }
        .actionLinkDelete:hover { background: var(--dangerBg); border-color: var(--dangerInk); }
        .formGrid { display: grid; gap: 16px; max-width: 580px; }
        .fieldGroup { display: grid; gap: 6px; }
        label { font-weight: 700; font-size: 0.9rem; }
        input[type="text"], input[type="email"], input[type="number"], input[type="date"], select {
            width: 100%;
            padding: 10px 12px;
            border-radius: 8px;
            border: 1px solid #C6BBB0;
            background: #FFFFFF;
            font: inherit;
            color: var(--inkPrimary);
        }
        input:focus, select:focus {
            outline: 3px solid rgba(242, 92, 5, 0.28);
            border-color: var(--accentOrange);
        }
        .errorBox {
            margin-bottom: 18px;
            padding: 14px 16px;
            border-radius: 10px;
            background: var(--dangerBg);
            border: 1px solid #F3B7B7;
            color: var(--dangerInk);
        }
        .errorBox ul { margin: 6px 0 0; padding-left: 20px; }
        .detailList {
            display: grid;
            gap: 10px;
            margin: 0 0 22px;
        }
        .detailRow {
            display: grid;
            grid-template-columns: 190px 1fr;
            gap: 12px;
            padding: 10px 14px;
            background: var(--bgCanvas);
            border-radius: 8px;
        }
        .detailTerm { font-weight: 800; color: var(--inkSecondary); }
        .detailVal { margin: 0; font-weight: 600; }
        .noticeBox {
            padding: 18px;
            border-radius: 10px;
            background: var(--surfaceApricot);
            border: 1px solid rgba(242, 92, 5, 0.35);
            color: var(--inkPrimary);
            margin-bottom: 18px;
            font-weight: 600;
        }
        .deletePromptBox {
            padding: 18px;
            border-radius: 10px;
            background: var(--dangerBg);
            border: 1px solid #F3B7B7;
            color: var(--dangerInk);
            margin-bottom: 20px;
        }
        @media (max-width: 640px) {
            .detailRow { grid-template-columns: 1fr; gap: 4px; }
        }
    </style>
</head>
<body>
    <header class="appTopBar">
        <div class="appTopInner">
            <div class="appBrand">
                <span class="appBadge" aria-hidden="true"><svg width="22" height="22" viewBox="0 0 36 36" fill="none"><circle cx="18" cy="18" r="13" stroke="#5FA8FF" stroke-width="2.2" stroke-dasharray="56 14" stroke-linecap="round"/><polygon points="18,4 32,18 18,32 4,18" stroke="#F25C05" stroke-width="2.6" stroke-linejoin="round"/><polygon points="18,11 25,18 18,25 11,18" fill="#F25C05"/><circle cx="18" cy="18" r="2.8" fill="#FAF7F2"/></svg></span>
                <div>
                    <h1 class="appTitle">Vehicle Rental Information System</h1>
                    <span class="appSubtitle">Alfred Jr. D. Noche (Choy) | PHP &amp; PDO CRUD System</span>
                </div>
            </div>
            <a class="hubBackLink" href="../../mini-projects.php">Back to Mini Projects Hub</a>
        </div>
    </header>
    <main class="appMain">
        <div class="panelCard">
            <div class="panelHeader">
                <h2 class="panelHeading">Edit Record</h2>
                <a class="btnSecondary" href="index.php">Back to List</a>
            </div>
            <?php if (!$record): ?>
                <div class="noticeBox">Record not found.</div>
                <a class="btnPrimary" href="index.php">Back to List</a>
            <?php else: ?>
                <?php if (!empty($errors)): ?>
                    <div class="errorBox" role="alert">
                        <strong>Please fix the following errors:</strong>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?php echo htmlspecialchars((string)$error, ENT_QUOTES, 'UTF-8'); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>
                <form method="post" action="edit.php?id=<?php echo (int)$record['id']; ?>" class="formGrid">
                    <input type="hidden" name="id" value="<?php echo (int)$record['id']; ?>">
                <div class="fieldGroup">
                    <label for="customer_name">Customer Name</label>
                    <input type="text" id="customer_name" name="customer_name" maxlength="100" value="<?php echo htmlspecialchars((string)$formData['customer_name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="fieldGroup">
                    <label for="vehicle_plate">Vehicle Plate</label>
                    <input type="text" id="vehicle_plate" name="vehicle_plate" maxlength="20" value="<?php echo htmlspecialchars((string)$formData['vehicle_plate'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="fieldGroup">
                    <label for="rental_start">Rental Start Date</label>
                    <input type="date" id="rental_start" name="rental_start" value="<?php echo htmlspecialchars((string)$formData['rental_start'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="fieldGroup">
                    <label for="return_date">Return Date</label>
                    <input type="date" id="return_date" name="return_date" value="<?php echo htmlspecialchars((string)$formData['return_date'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                    <div class="btnRow">
                        <button type="submit" class="btnPrimary">Update Record</button>
                        <a class="btnSecondary" href="index.php">Cancel</a>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>