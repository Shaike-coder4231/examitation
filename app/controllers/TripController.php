<?php
class TripController
{
    private Trip $model;

    public function __construct()
    {
        $this->model = new Trip();
    }

    public function index(): void
    {
        $rows = $this->model->getAll();
        $trips = array_map('withTripCost', $rows); // callback: расчет стоимости по времени
        View::render('trips/list', ['trips' => $trips]);
    }

    public function create(): void
    {
        $free = (new Scooter())->getAll('available'); // фильтр: только свободные
        View::render('trips/form', ['scooters' => $free]);
    }

    public function store(): void
    {
        try {
            $this->model->create(['scooter_id' => (int)($_POST['scooter_id'] ?? 0)]);
        } catch (Throwable $e) {
            ErrorHandler::log('Trip create failed: ' . $e->getMessage());
        }
        header('Location: /trips/list');
        exit;
    }

    public function finish(string $id): void
    {
        try {
            $this->model->finish((int)$id);
        } catch (Throwable $e) {
            ErrorHandler::log('Trip finish failed: ' . $e->getMessage());
        }
        header('Location: /trips/list');
        exit;
    }
}