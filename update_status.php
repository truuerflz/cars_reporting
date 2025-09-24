<?php
require_once 'config.php';

if (!isset($_GET['id'])) {
    header('Location: index.php');
    exit;
}

$id = $_GET['id'];
$error = '';

$stmt = $pdo->prepare("SELECT * FROM cars WHERE id = ?");
$stmt->execute([$id]);
$car = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$car) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'];
    
    $stmt = $pdo->prepare("UPDATE cars SET status = ? WHERE id = ?");
    if ($stmt->execute([$status, $id])) {
        header('Location: index.php');
        exit;
    } else {
        $error = "Не удалось изменить статус.";
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Изменить статус автомобиля</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-sync-alt"></i> Изменить статус автомобиля</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <p><strong>Модель:</strong> <?= htmlspecialchars($car['model']) ?></p>
                            <p><strong>Гос. номер:</strong> <?= htmlspecialchars($car['license_plate']) ?></p>
                            <p><strong>Текущий статус:</strong> 
                                <span class="badge bg-<?= $car['status'] == 'в эксплуатации' ? 'success' : ($car['status'] == 'в ремонте' ? 'warning' : 'danger') ?>">
                                    <?= $car['status'] ?>
                                </span>
                            </p>
                        </div>

                        <form method="post">
                            <div class="mb-3">
                                <label for="status" class="form-label">Новый статус</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="в эксплуатации" <?= $car['status'] == 'в эксплуатации' ? 'selected' : '' ?>>В эксплуатации</option>
                                    <option value="в ремонте" <?= $car['status'] == 'в ремонте' ? 'selected' : '' ?>>В ремонте</option>
                                    <option value="списан" <?= $car['status'] == 'списан' ? 'selected' : '' ?>>Списан</option>
                                    <option value="продан" <?= $car['status'] == 'продан' ? 'selected' : '' ?>>Продан</option>
                                </select>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="index.php" class="btn btn-secondary me-md-2">Отмена</a>
                                <button type="submit" class="btn btn-primary">Обновить статус</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>