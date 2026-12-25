<h1>Самокаты <?= (!empty($isFavoritesPage)) ? '— избранное' : '' ?></h1>

<?php if (empty($isFavoritesPage)): ?>
<form method="get" action="/scooters/list" class="filter">
    <label>Статус:
        <select name="status" onchange="this.form.submit()">
            <option value="">— все —</option>
            <option value="available"   <?= $status === 'available' ? 'selected' : '' ?>>Свободен</option>
            <option value="busy"        <?= $status === 'busy' ? 'selected' : '' ?>>В поездке</option>
            <option value="maintenance" <?= $status === 'maintenance' ? 'selected' : '' ?>>Ремонт</option>
        </select>
    </label>
    <button type="submit" class="btn">Показать</button>
</form>
<?php endif; ?>

<?php if (empty($scooters)): ?>
    <p class="muted">Ничего не найдено.</p>
<?php else: ?>
<table>
    <thead>
    <tr><th>ID</th><th>Модель</th><th>Статус</th><th>Цена, ₽/мин</th><th>Действия</th></tr>
    </thead>
    <tbody>
    <?php foreach ($scooters as $s): ?>
        <tr>
            <td><?= (int)$s['id'] ?></td>
            <td><?= e($s['model']) ?></td>
            <td><span class="badge badge-<?= e($s['status']) ?>"><?= e($s['status_label']) ?></span></td>
            <td><?= number_format((float)$s['price_per_minute'], 2, ',', ' ') ?></td>
            <td class="actions">
                <a class="btn btn-small" href="/scooters/edit/<?= (int)$s['id'] ?>">Изменить</a>
                <?php if (!in_array((int)$s['id'], $favorites ?? [], true)): ?>
                    <a class="btn btn-small btn-fav" href="/favorites/add/<?= (int)$s['id'] ?>">★ В избранное</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>
<?php endif; ?>