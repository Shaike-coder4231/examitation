<?php
class ScooterController
{
    private Scooter $model;

    public function __construct()
    {
        $this->model = new Scooter();
    }

    // /scooters/list?status=available  — фильтр по статусу
    public function index(): void
    {
        $status = $_GET['status'] ?? null;
        $rows = $this->model->getAll($status);
        $scooters = array_map('withScooterLabel', $rows); // функция высшего порядка + callback

        View::render('scooters/list', [
            'scooters'  => $scooters,
            'status'    => $status,
            'favorites' => $_SESSION['favorites'] ?? [],
        ]);
    }

    public function create(): void
    {
        View::render('scooters/form', ['scooter' => null]);
    }

    public function store(): void
    {
        $this->model->create($this->requestData());
        header('Location: /scooters/list');
        exit;
    }

    public function edit(string $id): void
    {
        $scooter = $this->model->getById((int)$id);
        if (!$scooter) {
            http_response_code(404);
            View::render('errors/404');
            return;
        }
        View::render('scooters/form', ['scooter' => $scooter]);
    }

    public function update(string $id): void
    {
        $this->model->update((int)$id, $this->requestData());
        header('Location: /scooters/list');
        exit;
    }

    // СЕССИИ: избранное
    public function addFavorite(string $id): void
    {
        $fav = $_SESSION['favorites'] ?? [];
        $fav[] = (int)$id;
        $_SESSION['favorites'] = array_values(array_unique($fav));
        header('Location: /scooters/list');
        exit;
    }

    public function favorites(): void
    {
        $ids = $_SESSION['favorites'] ?? [];
        $rows = [];
        foreach ($ids as $id) {
            $row = $this->model->getById($id);
            if ($row) $rows[] = $row;
        }
        View::render('scooters/list', [
            'scooters'        => array_map('withScooterLabel', $rows),
            'status'          => null,
            'favorites'       => $ids,
            'isFavoritesPage' => true,
        ]);
    }

    private function requestData(): array
    {
        return [
            'model'            => trim($_POST['model'] ?? ''),
            'status'           => $_POST['status'] ?? 'available',
            'price_per_minute' => (float)($_POST['price_per_minute'] ?? 0),
        ];
    }
}