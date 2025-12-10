<?php

namespace App\Http\Controllers;

use App\Http\Repositories\OrderRepository;
use App\Http\Requests\AddOrderPositionsRequest;
use App\Http\Requests\ChangeOrderStatusRequest;
use App\Http\Requests\CreateOrderRequest;
use App\Http\Resources\AddOrderPositionsResource;
use App\Http\Resources\CreateOrderResource;
use App\Http\Resources\ErrorResource;
use App\Http\Resources\GetOneOrderResource;
use App\Http\Resources\GetPendingOrdersResource;
use App\Http\Resources\UpdateOrderStatusResource;
use function PHPUnit\Framework\isArray;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderRepository $orders
    ) {
    }
    public function store(CreateOrderRequest $req)
    {

        $validated = $req->validated();

        $user = auth('sanctum')->user();

        $orederData = [
            'work_shift_id' => $validated['work_shift_id'],
            'user_id' => $user->id,
            'table_id' => $validated['table_id'],
            'number_of_persons' => $validated['number_of_persons'],
        ];

        $order = $this->orders->store($orederData);

        return is_array($order)
            ? new ErrorResource($order['status'], $order['error'])
            : new CreateOrderResource($order);
    }

    public function addItems($id, AddOrderPositionsRequest $req)
    {
        $validated = $req->validated();

        $userId = auth('sanctum')->user()->id;

        $addedItems = $this->orders->addItems($id, $validated, $userId);

        return is_array($addedItems)
            ? new ErrorResource($addedItems['status'], $addedItems['message'])
            : AddOrderPositionsResource::collection($addedItems);
    }

    public function show($id)
    {
        $user = auth('sanctum')->user();

        $order = $this->orders->show($id, $user->id);

        return is_array($order)
            ? new ErrorResource($order['status'], $order['error'])
            : new GetOneOrderResource($order);
    }

    public function getAccepted($id)
    {
        $userId = auth('sanctum')->user()->id;

        $orders = $this->orders->getAccepted($userId, $id);

        return is_array($orders)
            ? new ErrorResource($orders['status'], $orders['error'])
            : GetOneOrderResource::collection($orders);
    }

    public function changeStatus($id, ChangeOrderStatusRequest $req)
    {
        $validated = $req->validated();
        $user = auth('sanctum')->user();

        $changedOreder = $this->orders->changeStatus($id, $validated['status'], $user->id);

        return is_array($changedOreder)
            ? new ErrorResource($changedOreder['status'], $changedOreder['error'])
            : new UpdateOrderStatusResource($changedOreder);
    }

    public function getTaken()
    {
        $userId = auth('sanctum')->user()->id;

        $orders = $this->orders->getTaken($userId);
        return is_array($orders)
            ? new ErrorResource($orders['status'], $orders['error'])
            : GetPendingOrdersResource::collection($orders);
    }


}
