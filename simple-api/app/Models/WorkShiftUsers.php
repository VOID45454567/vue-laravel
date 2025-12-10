<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Symfony\Component\HttpFoundation\Response;

class WorkShiftUsers extends Model
{
    protected $table = 'work_shift_users';
    protected $primaryKey = 'id';

    public $timestamps = true;
    protected $fillable = [
        'user_id',
        'work_shift_id',
    ];

    protected $casts = [
        'work_shift_id' => 'integer',
        'user_id' => 'integer',
    ];

    public static function addToShift($shiftId, $workerId)
    {
        $shift = WorkShift::find($shiftId);
        $user = User::with('role')->find($workerId);

        if (!$shift) {
            return [
                'error' => 'Смены с таким id не существует',
                'status' => Response::HTTP_NOT_FOUND
            ];
        }

        if (!$user) {
            return [
                'error' => 'Пользователь не найден',
                'status' => Response::HTTP_NOT_FOUND
            ];
        }

        if ($user->role && $user->role->name === 'admin') {
            return [
                'error' => 'Нельзя добавить админа на смену',
                'status' => Response::HTTP_CONFLICT
            ];
        }

        if ($shift->users()->where('user_id', $workerId)->exists()) {
            return [
                'error' => 'Работник уже на смене',
                'status' => 409
            ];
        }

        $shift->users()->attach($workerId);

        $user->update([
            'status' => 'active'
        ]);

        return $user;
    }
}
