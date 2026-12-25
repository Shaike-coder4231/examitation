<h1>Начать поездку</h1>

<?php if (empty($scooters)): ?>
    <p class="muted">Свободных самокатов нет.</p>
    <a class="btn" href="/scooters/list">К списку</a>
<?php else: ?>
<form method="post" class="card" action="/trips/store">
    <label>Самокат
        <select name="scooter_id" required>
            <?php foreach ($scooters as $s): ?>
                <option value="<?= (int)$s['id'] ?>">
                    <?= e($s['model']) ?> (<?= number_format((float)$s['price_per_minute'], 2, ',', ' ') ?> ₽/мин)
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <button type="submit" class="btn">Начать</button>
</form>
<?php endif; ?>