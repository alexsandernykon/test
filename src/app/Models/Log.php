<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['info', 'errors', 'response_code', 'response_time'])]
class Log extends Model
{
    protected function casts(): array
    {
        return [
            'info' => 'array',
            'errors' => 'array',
        ];
    }
}
