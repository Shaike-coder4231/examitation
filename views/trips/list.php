<h1>Поездки</h1>
<a class="btn" href="/trips/create">Начать поездку</a>

<table>
    <thead>
    <tr><th>ID</th><th>Самокат</th><th>Начало</th><th>Конец</th><th>Минут</th><th>Стоимость, ₽</th><th></th></tr>
    </thead>
    <tbody>
    <?php foreach ($trips as $t): ?>
        <tr>
            <td><?= (int)$t['id'] ?></td>
            <td><?= e($t['model']) ?></td>
            <td><?= e($t['start_time']) ?></td>
            <td><?= $t['end_time'] !== null ? e($t['end_time']) : '— в процессе —' ?></td>
            <td><?= $t['minutes'] ?? '—' ?></td>
            <td><?= $t['cost'] !== null ? number_format((float)$t['cost'], 2, ',', ' ') : '—' ?></td>
            <td>
                <?php if ($t['end_time'] === null): ?>
                    <a class="btn btn-small" href="/trips/finish/<?= (int)$t['id'] ?>">Завершить</a>
                <?php endif; ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>