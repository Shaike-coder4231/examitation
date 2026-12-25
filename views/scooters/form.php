<?php $isEdit = ($scooter !== null); ?>
<h1><?= $isEdit ? 'Самокат #' . (int)$scooter['id'] : 'Новый самокат' ?></h1>

<form method="post" class="card"
      action="<?= $isEdit ? '/scooters/update/' . (int)$scooter['id'] : '/scooters/store' ?>">
    <label>Модель
        <input type="text" name="model" required maxlength="100"
               value="<?= e($scooter['model'] ?? old('model')) ?>">
    </label>

    <label>Статус
        <select name="status">
            <?php
            $statuses = ['available' => 'Свободен', 'busy' => 'В поездке', 'maintenance' => 'Ремонт'];
            $current  = $scooter['status'] ?? old('status', 'available');
            foreach ($statuses as $value => $label): ?>
                <option value="<?= $value ?>" <?= $current === $value ? 'selected' : '' ?>><?= $label ?></option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Цена, ₽/мин
        <input type="number" name="price_per_minute" step="0.01" min="0" required
               value="<?= e((string)($scooter['price_per_minute'] ?? old('price_per_minute', '5.00'))) ?>">
    </label>

    <button type="submit" class="btn">Сохранить</button>
    <a href="/scooters/list" class="btn btn-secondary">Отмена</a>
</form>