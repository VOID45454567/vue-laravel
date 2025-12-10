<?php

namespace App\Http\Repositories;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\User;
use App\Models\WorkShift;
use App\Models\WorkShiftUsers;
use Illuminate\Http\Exceptions\HttpResponseException;
use Symfony\Component\HttpFoundation\Response;
class OrderRepository
{
    public function store(array $data)
    {
        $user = User::find($data['user_id'])->first();

        if (!$user) {
            return [
                'error' => 'Официанта с таким id нет',
                'status' => 404
            ];
        }

        $shift = WorkShift::where('id', $data['work_shift_id'])->first();

        if (!$shift) {
            return [
                'error' => 'Смены с таким id нет',
                'status' => 404
            ];
        }

        if (!$shift->active) {
            return [
                'error' => 'Эта смена неактивна',
                'status' => 403
            ];
        }

        $isUserOnShift = $this->isUserOnShift($data['user_id'], $data['work_shift_id']);

        if (!$isUserOnShift) {
            return [
                'error' => 'Официант не работает на этой смене',
                'status' => 403
            ];
        }
        $order = Order::create($data);

        return $order->refresh();
    }

    public function addItems($orderId, array $items, $userId)
    {
        // dd($items['order_items']);
        $order = Order::find($orderId);

        if (!$order) {
            return [
                'error' => 'Такого заказа нету',
                'status' => 404
            ];
        }

        $isCurrentUser = $order->whereUserId($userId)
            ->exists();
        if (!$isCurrentUser) {
            return [
                'error' => 'Вы не принимали этот заказ',
                'status' => 403
            ];
        }

        $isUserOnShift = $this->isUserOnShift($userId, $order->workShift->id);
        if (!$isUserOnShift) {
            return [
                'error' => 'Официант не работает на этой смене',
                'status' => 403
            ];
        }

        foreach ($items as $item) {
            $order->orderItems()->create([
                'order_id' => $order->id,
                'price' => MenuItem::find($item[0]['menu_item_id'])->price,
                'menu_item_id' => $item[0]['menu_item_id'],
                'count' => $item[0]['count']
            ]);
        }

        $createdItems = $order->orderItems;

        return $createdItems;

    }

    public function show($id, $userId)
    {
        $order = Order::find($id);

        if (!$order) {
            return [
                'error' => 'Такого заказа нету',
                'status' => 404
            ];
        }

        $isCurrentUser = $order->whereUserId($userId)
            ->exists();
        if (!$isCurrentUser) {
            return [
                'error' => 'Вы не принимали этот заказ',
                'status' => 403
            ];
        }

        $isUserOnShift = $this->isUserOnShift($userId, $order->workShift->id);
        if (!$isUserOnShift) {
            return [
                'error' => 'Официант не работает на этой смене',
                'status' => 403
            ];
        }

        if ($order->status !== 'pending') {
            return [
                'error' => 'Доступны только приянтые заказы',
                'status' => 409
            ];
        }
        return $order;
    }

    public function getAccepted($userId, $shiftId)
    {
        $shift = WorkShift::find($shiftId);

        if (!$shift) {
            return [
                'error' => 'Смены с таким id нет',
                'status' => 404
            ];
        }

        $isUserOnShift = $this->isUserOnShift($userId, $shiftId);

        if (!$isUserOnShift) {
            return [
                'error' => 'Официант не работает на этой смене',
                'status' => 403
            ];
        }

        $orders = $shift->orders->where('status', 'pending');

        return $orders;
    }

    public function changeStatus($orderId, $status, $userId)
    {
        $order = Order::with('workShift')->find($orderId);

        if (!$order) {
            return [
                'error' => 'Заказа с таким id нет',
                'status' => 404
            ];
        }

        if (!$order->workShift->active) {
            return [
                'error' => 'Вы не можете изменить заказ закрытой смены',
                'status' => 403
            ];
        }

        if ($order->status === $status) {
            return [
                'error' => 'Нельзя изменить на текущий статус',
                'status' => 403
            ];
        }

        $user = User::with('role')->find($userId);
        $userRole = $user->role->name;

        if ($userRole === 'waiter') {
            $isUserOnShift = $this->isUserOnShift($userId, $order->work_shift_id);
            if (!$isUserOnShift) {
                return [
                    'error' => 'Официант не работает на этой смене',
                    'status' => 403
                ];
            }

            if ($order->user_id !== $userId) {
                return [
                    'error' => 'Вы не приняли этот заказ',
                    'status' => 403
                ];
            }

            $allowedActionsWaiter = ($order->status === 'pending' && $status === 'cancelled') || ($order->status === 'completed' && $status === 'paid');

            if (!$allowedActionsWaiter) {
                return [
                    'error' => 'Нельзя изменить статус',
                    'status' => 403
                ];
            }
        } elseif ($userRole === 'baker') {
            $isUserOnShift = $this->isUserOnShift($userId, $order->work_shift_id);
            if (!$isUserOnShift) {
                return [
                    'error' => 'Вы не на этой смене',
                    'status' => 403
                ];
            }



            $allowedBakerActions = $order->status === 'pending' && $status === 'completed';

            if (!$allowedBakerActions) {
                return [
                    'error' => 'Повар не может изменить с ' . $order->status . ' на ' . $status,
                    'status' => 403
                ];
            }
        }



        $order->update([
            'status' => $status
        ]);

        return $order;
    }

    public function getTaken($userId)
    {

        $shift = WorkShift::where('active', true)->first();

        if (!$shift) {
            return [
                'error' => 'Сейчас нет активных смен',
                'status' => 403
            ];
        }

        $isUserOnShift = $this->isUserOnShift($userId, $shift->id);
        if (!$isUserOnShift) {
            return [
                'error' => 'Повар не работает на этой смене',
                'status' => 403
            ];
        }

        $orders = $shift->orders->where('status', 'pending');


        return $orders;
    }

    private function isUserOnShift($userId, $shiftId)
    {
        return WorkShiftUsers::
            whereWorkShiftId($shiftId)
            ->whereUserId($userId)
            ->exists();
    }
}