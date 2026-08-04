<?php
require_once __DIR__ . '/config.php';

$successMessage = '';
$errorMessage = '';

$msg = $_GET['msg'] ?? '';
if ($msg === 'added') {
    $successMessage = 'Podatak je uspješno dodan.';
} elseif ($msg === 'updated') {
    $successMessage = 'Podatak je uspješno ažuriran.';
} elseif ($msg === 'deleted') {
    $successMessage = 'Podatak je uspješno obrisan.';
}

try {
    $stmt = $pdo->query('SELECT * FROM `companies` ORDER BY id DESC LIMIT 100');
    $companies = $stmt->fetchAll();
} catch (Exception $e) {
    $errorMessage = 'Greška pri učitavanju podataka: ' . htmlspecialchars($e->getMessage());
    $companies = [];
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Popis kompanija</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; line-height: 1.5; }
        .toolbar { margin-bottom: 20px; }
        .toolbar a { display: inline-block; background: #0070f3; color: #fff; padding: 10px 16px; border-radius: 4px; text-decoration: none; }
        .messages { margin-bottom: 20px; padding: 12px; border-radius: 6px; }
        .messages.success { background: #e6ffed; color: #046a06; border: 1px solid #7fd47f; }
        .messages.error { background: #ffebeb; color: #7f1f1f; border: 1px solid #e87c7c; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f4f4f4; }
        .actions a, .actions button { margin-right: 8px; }
        .actions form { display: inline; }
        button { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; }
        button.delete { background: #d32f2f; color: #fff; }
        button.edit { background: #0070f3; color: #fff; }
    </style>
</head>
<body>
    <h1>Popis kompanija</h1>

    <div class="toolbar">
        <a href="create.php">Dodaj novu kompaniju</a>
    </div>

    <?php if ($successMessage): ?>
        <div class="messages success"><?php echo htmlspecialchars($successMessage); ?></div>
    <?php endif; ?>

    <?php if ($errorMessage): ?>
        <div class="messages error"><?php echo htmlspecialchars($errorMessage); ?></div>
    <?php endif; ?>

    <?php if (empty($companies)): ?>
        <p>Nema unesenih kompanija.</p>
    <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Naziv</th>
                    <th>Email</th>
                    <th>Adresa</th>
                    <th>Telefon</th>
                    <th>Web</th>
                    <th>Opis</th>
                    <th>Uneseno</th>
                    <th>Akcije</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($companies as $company): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($company['id']); ?></td>
                        <td><?php echo htmlspecialchars($company['company_name']); ?></td>
                        <td><?php echo htmlspecialchars($company['company_email'] ?: '-'); ?></td>
                        <td><?php echo htmlspecialchars($company['company_address'] ?: '-'); ?></td>
                        <td><?php echo htmlspecialchars($company['company_phone'] ?: '-'); ?></td>
                        <td><?php echo htmlspecialchars($company['company_website'] ?: '-'); ?></td>
                        <td><?php echo nl2br(htmlspecialchars($company['company_description'] ?: '-')); ?></td>
                        <td><?php echo htmlspecialchars($company['created_at']); ?></td>
                        <td class="actions">
                            <a class="edit" href="edit.php?id=<?php echo urlencode($company['id']); ?>">Uredi</a>
                            <form method="post" action="delete.php" onsubmit="return confirm('Jeste li sigurni da želite obrisati ovaj zapis?');">
                                <input type="hidden" name="company_id" value="<?php echo htmlspecialchars($company['id']); ?>">
                                <button type="submit" class="delete">Obriši</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
