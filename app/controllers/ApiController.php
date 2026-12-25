<?php
class ApiController
{
    private const TOKEN = 'scooter-api-token-2026';

    // Вызывается маршрутом скелета: GET /api/(.+)
    public function handle(string $resource): void
    {
        header('Content-Type: application/json; charset=utf-8');

        // Безопасность: проверка токена в заголовке Authorization
        $auth = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if ($auth !== 'Bearer ' . self::TOKEN) {
            http_response_code(401);
            echo json_encode(['error' => 'Unauthorized: invalid token'], JSON_UNESCAPED_UNICODE);
            return;
        }

        if ($resource === 'scooters') {
            $rows = (new Scooter())->getAll();
            echo json_encode([
                'count' => count($rows),
                'data'  => array_map('withScooterLabel', $rows),
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        if ($resource === 'trips') {
            $rows = (new Trip())->getAll();
            echo json_encode([
                'count' => count($rows),
                'data'  => array_map('withTripCost', $rows),
            ], JSON_UNESCAPED_UNICODE);
            return;
        }

        http_response_code(404);
        echo json_encode(['error' => 'Resource not found'], JSON_UNESCAPED_UNICODE);
    }
}