<?php
require_once 'config.php';

$stmt = $pdo->query('SELECT * FROM `rentals` ORDER BY id DESC');
$records = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Records | Vehicle Rental Information System</title>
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
                <h2 class="panelHeading">All Records</h2>
                <a class="btnPrimary" href="create.php">+ Add New Record</a>
            </div>
            <?php if (empty($records)): ?>
                <div class="noticeBox">No records found.</div>
            <?php else: ?>
                <div class="tableWrap">
                    <table>
                        <thead>
                            <tr>
                            <th>ID</th>
                            <th>Customer Name</th>
                            <th>Vehicle Plate</th>
                            <th>Rental Start Date</th>
                            <th>Return Date</th>
                            <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($records as $record): ?>
                            <tr>
                            <td><?php echo htmlspecialchars((string)$record['id'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars((string)$record['customer_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars((string)$record['vehicle_plate'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars((string)$record['rental_start'], ENT_QUOTES, 'UTF-8'); ?></td>
                            <td><?php echo htmlspecialchars((string)$record['return_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td>
                                    <div class="actionLinks">
                                        <a class="actionLink" href="view.php?id=<?php echo (int)$record['id']; ?>">View</a>
                                        <a class="actionLink" href="edit.php?id=<?php echo (int)$record['id']; ?>">Edit</a>
                                        <a class="actionLink actionLinkDelete" href="delete.php?id=<?php echo (int)$record['id']; ?>">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </main>
</body>
</html>