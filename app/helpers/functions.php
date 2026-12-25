<?php
/**
 * Р’СЃРїРѕРјРѕРіР°С‚РµР»СЊРЅС‹Рµ С„СѓРЅРєС†РёРё
 */

function e(string $str): string {
    return htmlspecialchars($str, ENT_QUOTES, 'UTF-8');
}

function dd(mixed $var): void {
    echo '<pre>';
    var_dump($var);
    echo '</pre>';
    die;
}

function old(string $key, string $default = ''): string {
    return $_POST[$key] ?? $default;
}
/**
 * Callback: добавляет человекочитаемый статус самоката
 */
function withScooterLabel(array $scooter): array
{
    $labels = [
        'available'   => 'Свободен',
        'busy'        => 'В поездке',
        'maintenance' => 'Ремонт',
    ];
    $scooter['status_label'] = $labels[$scooter['status']] ?? $scooter['status'];
    return $scooter;
}

/**
 * Callback: бизнес-логика варианта 5 — расчет стоимости поездки по времени
 */
function withTripCost(array $trip): array
{
    if (empty($trip['end_time'])) {
        $trip['minutes'] = null;
        $trip['cost']    = null;
        return $trip;
    }
    $seconds = strtotime($trip['end_time']) - strtotime($trip['start_time']);
    $minutes = max(1, (int)ceil($seconds / 60));
    $trip['minutes'] = $minutes;
    $trip['cost']    = round($minutes * (float)$trip['price_per_minute'], 2);
    return $trip;
}