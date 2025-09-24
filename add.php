<?php
require_once 'config.php';

$model = $license_plate = $year = $description = '';
$status = 'в эксплуатации';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $model = trim($_POST['model']);
    $license_plate = trim($_POST['license_plate']);
    $year = intval($_POST['year']);
    $description = trim($_POST['description']);
    $status = $_POST['status'];

    // Валидация
    if (empty($model) || empty($license_plate) || empty($year)) {
        $error = "Поля 'Модель', 'Гос. номер' и 'Год выпуска' обязательны для заполнения.";
    } elseif ($year < 1900 || $year > date('Y') + 1) {
        $error = "Укажите корректный год выпуска.";
    } else {
        try {
            $stmt = $pdo->prepare("INSERT INTO cars (model, license_plate, year, description, status) VALUES (?, ?, ?, ?, ?)");
            if ($stmt->execute([$model, $license_plate, $year, $description, $status])) {
                header('Location: index.php');
                exit;
            }
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Ошибка дублирования гос. номера
                $error = "Автомобиль с таким гос. номером уже существует.";
            } else {
                $error = "Не удалось добавить автомобиль: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить автомобиль</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0"><i class="fas fa-car"></i> Добавить новый автомобиль</h4>
                    </div>
                    <div class="card-body">
                        <?php if ($error): ?>
                            <div class="alert alert-danger"><?= $error ?></div>
                        <?php endif; ?>

                        <form method="post">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="model" class="form-label">Модель автомобиля *</label>
                                    <input type="text" class="form-control" id="model" name="model" 
                                           value="<?= htmlspecialchars($model) ?>" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="license_plate" class="form-label">Государственный номер *</label>
                                    <input type="text" class="form-control" id="license_plate" name="license_plate" 
                                           value="<?= htmlspecialchars($license_plate) ?>" required 
                                           placeholder="А123БВ77">
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="year" class="form-label">Год выпуска *</label>
                                    <input type="number" class="form-control" id="year" name="year" 
                                           value="<?= htmlspecialchars($year) ?>" min="1900" max="<?= date('Y') + 1 ?>" 
                                           required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Статус</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="в эксплуатации" <?= $status == 'в эксплуатации' ? 'selected' : '' ?>>В эксплуатации</option>
                                        <option value="в ремонте" <?= $status == 'в ремонте' ? 'selected' : '' ?>>В ремонте</option>
                                        <option value="списан" <?= $status == 'списан' ? 'selected' : '' ?>>Списан</option>
                                        <option value="продан" <?= $status == 'продан' ? 'selected' : '' ?>>Продан</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Описание / Примечания</label>
                                <textarea class="form-control" id="description" name="description" rows="3" 
                                          placeholder="Дополнительная информация об автомобиле..."><?= htmlspecialchars($description) ?></textarea>
                            </div>
                            
                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <a href="index.php" class="btn btn-secondary me-md-2">Отмена</a>
                                <button type="submit" class="btn btn-primary">Добавить автомобиль</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>