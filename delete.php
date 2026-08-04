<?php
require_once __DIR__ . '/config.php';

$company_id = $_POST['company_id'] ?? null;
if (!ctype_digit((string)$company_id)) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('DELETE FROM `companies` WHERE id = ?');
$stmt->execute([$company_id]);

header('Location: index.php?msg=deleted');
exit;
