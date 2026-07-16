<?php

namespace App\Models\Admin;

use Illuminate\Foundation\Auth\User as Authenticatable; // សំខាន់ខ្លាំង! មិនមែន Illuminate\Database\Eloquent\Model ធម្មតាទេ
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }
}
