<?php

namespace App\Http\Repositories;

use App\Models\User;
use App\Models\WorkShift;

class ShiftRepository
{
    public function store(array $data)
    {
        return WorkShift::create($data);
    }

    public function open($id)
    {

        $activeShifts = WorkShift::where('active', 'true')
            ->get();

        if ($activeShifts->count() !== 0) {
            return [
                'error' => 'Уже есть открытые смены',
                'status' => 409
            ];
        }

        $shift = WorkShift::find($id);

        if (!$shift) {
            return [
                'error' => 'Смены с таким id не существует',
                'status' => 404
            ];
        }

        if ($shift->active) {
            return [
                'error' => 'Сменa с таким id уже активна',
                'status' => 409
            ];
        }

        $shift->update(['active' => true]);

        return $shift;
    }

    public function close($id)
    {
        $shift = WorkShift::find($id);

        if (!$shift) {
            return [
                'error' => 'Смены с таким id не существует',
                'status' => 404
            ];
        }

        if (!$shift->active) {
            return [
                'error' => 'Смена с таким id уже закрыта',
                'status' => 409
            ];
        }

        $shift->update(['active' => false]);

        // $shift->users()->where([]);

        return $shift;
    }

    public function getShiftOrders($id)
    {
        $shift = WorkShift::find($id);

        if (!$shift) {
            return [
                'error' => 'Смена не найденна',
                'status' => 404
            ];
        }

        $orders = $shift->orders;

        if (!$orders) {
            return [
                'error' => 'Заказы не найденны',
                'status' => 404
            ];
        }
        return $shift;
    }
}