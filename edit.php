<?php
require_once __DIR__ . '/config.php';

$errors = [];
$company = null;

$company_id = $_GET['id'] ?? null;
if (!ctype_digit((string)$company_id)) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM `companies` WHERE id = ? LIMIT 1');
$stmt->execute([$company_id]);
$company = $stmt->fetch();
if (!$company) {
    header('Location: index.php');
    exit;
}

$company_name = $company['company_name'];
$company_email = $company['company_email'];
$company_address = $company['company_address'];
$company_phone = $company['company_phone'];
$company_website = $company['company_website'];
$company_description = $company['company_description'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $company_name = trim($_POST['company_name'] ?? '');
    $company_email = trim($_POST['company_email'] ?? '');
    $company_address = trim($_POST['company_address'] ?? '');
    $company_phone = trim($_POST['company_phone'] ?? '');
    $company_website = trim($_POST['company_website'] ?? '');
    $company_description = trim($_POST['company_description'] ?? '');

    if ($company_name === '') {
        $errors[] = 'Naziv kompanije je obavezan.';
    }

    if ($company_email !== '' && !filter_var($company_email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Unesite ispravan email.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('UPDATE `companies` SET company_name = ?, company_email = ?, company_address = ?, company_phone = ?, company_website = ?, company_description = ? WHERE id = ?');
        $stmt->execute([
            $company_name,
            $company_email ?: null,
            $company_address ?: null,
            $company_phone ?: null,
            $company_website ?: null,
            $company_description ?: null,
            $company_id,
        ]);

        header('Location: index.php?msg=updated');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="hr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Uredi kompaniju</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        form { max-width: 600px; }
        label { display: block; margin-bottom: 12px; }
        input[type="text"], input[type="email"], textarea { width: 100%; padding: 8px; box-sizing: border-box; }
        button, .cancel { padding: 10px 16px; border: none; border-radius: 4px; cursor: pointer; }
        button { background: #0070f3; color: #fff; }
        .cancel { display: inline-block; margin-left: 10px; background: #f0f0f0; color: #000; text-decoration: none; }
        .messages { margin-bottom: 20px; padding: 12px; border-radius: 6px; background: #ffebeb; color: #7f1f1f; border: 1px solid #e87c7c; }
    </style>
</head>
<body>
    <h1>Uredi kompaniju</h1>

    <?php if (!empty($errors)): ?>
        <div class="messages">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?php echo htmlspecialchars($error); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="">
        <label>Naziv kompanije:<br>
            <input type="text" name="company_name" value="<?php echo htmlspecialchars($company_name); ?>" required>
        </label>
        <label>Email:<br>
            <input type="email" name="company_email" value="<?php echo htmlspecialchars($company_email); ?>">
        </label>
        <label>Adresa:<br>
            <input type="text" name="company_address" value="<?php echo htmlspecialchars($company_address); ?>">
        </label>
        <label>Telefon:<br>
            <input type="text" name="company_phone" value="<?php echo htmlspecialchars($company_phone); ?>">
        </label>
        <label>Web stranica:<br>
            <input type="text" name="company_website" value="<?php echo htmlspecialchars($company_website); ?>">
        </label>
        <label>Opis:<br>
            <textarea name="company_description" rows="4"><?php echo htmlspecialchars($company_description); ?></textarea>
        </label>
        <button type="submit">Spremi promjene</button>
        <a class="cancel" href="index.php">Povratak</a>
    </form>
</body>
</html>
