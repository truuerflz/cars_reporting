<?php
require_once 'config.php';

$stats_stmt = $pdo->query("
    SELECT 
        COUNT(*) as total,
        SUM(status = 'в эксплуатации') as in_use,
        SUM(status = 'в ремонте') as in_repair,
        SUM(status = 'списан') as written_off,
        SUM(status = 'продан') as sold
    FROM cars
");
$stats = $stats_stmt->fetch(PDO::FETCH_ASSOC);

$cars_stmt = $pdo->query("SELECT * FROM cars ORDER BY created_at DESC");
$cars = $cars_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Система учёта автомобилей</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-4">
        <h1 class="text-center mb-4"><i class="fas fa-car"></i> Система учёта автомобилей</h1>
        
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary">
                    <div class="card-body">
                        <h5 class="card-title">Всего авто</h5>
                        <h2><?= $stats['total'] ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success">
                    <div class="card-body">
                        <h5 class="card-title">В эксплуатации</h5>
                        <h2><?= $stats['in_use'] ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-warning">
                    <div class="card-body">
                        <h5 class="card-title">В ремонте</h5>
                        <h2><?= $stats['in_repair'] ?></h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-danger">
                    <div class="card-body">
                        <h5 class="card-title">Списаны/Проданы</h5>
                        <h2><?= $stats['written_off'] + $stats['sold'] ?></h2>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2>Список автомобилей</h2>
            <a href="add.php" class="btn btn-success">
                <i class="fas fa-plus"></i> Добавить автомобиль
            </a>
        </div>

        <?php if (empty($cars)): ?>
            <div class="alert alert-info">Автомобилей не найдено. Добавьте первый автомобиль.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Модель</th>
                            <th>Гос. номер</th>
                            <th>Год выпуска</th>
                            <th>Описание</th>
                            <th>Статус</th>
                            <th>Дата добавления</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($cars as $car): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($car['model']) ?></strong></td>
                                <td><span class="badge bg-secondary"><?= htmlspecialchars($car['license_plate']) ?></span></td>
                                <td><?= htmlspecialchars($car['year']) ?></td>
                                <td><?= htmlspecialchars($car['description']) ?: '<span class="text-muted">Нет описания</span>' ?></td>
                                <td>
                                    <?php
                                    $status_badges = [
                                        'в эксплуатации' => 'bg-success',
                                        'в ремонте' => 'bg-warning',
                                        'списан' => 'bg-danger',
                                        'продан' => 'bg-secondary'
                                    ];
                                    ?>
                                    <span class="badge <?= $status_badges[$car['status']] ?>">
                                        <?= $car['status'] ?>
                                    </span>
                                </td>
                                <td><?= htmlspecialchars($car['created_at']) ?></td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <!-- Кнопка изменения статуса -->
                                        <a href="update_status.php?id=<?= $car['id'] ?>" class="btn btn-outline-primary" title="Изменить статус">
                                            <i class="fas fa-sync-alt"></i> Статус
                                        </a>
                                        
                                        <!-- Кнопка редактирования -->
                                        <a href="edit.php?id=<?= $car['id'] ?>" class="btn btn-outline-warning" title="Редактировать">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <!-- Кнопка удаления с модальным окном -->
                                        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" 
                                                data-car-id="<?= $car['id'] ?>" data-car-model="<?= htmlspecialchars($car['model']) ?>"
                                                data-car-license="<?= htmlspecialchars($car['license_plate']) ?>" title="Удалить">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Подтверждение удаления</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Вы уверены, что хотите удалить автомобиль <strong id="carModel"></strong> с гос. номером <strong id="carLicense"></strong>?</p>
                    <p class="text-danger"><small>Это действие нельзя отменить.</small></p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Отмена</button>
                    <a href="#" class="btn btn-danger" id="confirmDelete">Удалить</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var deleteModal = document.getElementById('deleteModal');
            deleteModal.addEventListener('show.bs.modal', function(event) {
                var button = event.relatedTarget;
                var carId = button.getAttribute('data-car-id');
                var carModel = button.getAttribute('data-car-model');
                var carLicense = button.getAttribute('data-car-license');
                
                document.getElementById('carModel').textContent = carModel;
                document.getElementById('carLicense').textContent = carLicense;
                document.getElementById('confirmDelete').href = 'delete.php?id=' + carId;
            });
        });
    </script>
</body>
</html>