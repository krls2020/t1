<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $guarded = [];

    public static function current(): self
    {
        return static::firstOrCreate(['id' => 1], [
            'name' => 'Jméno Příjmení',
            'country' => 'Česká republika',
            'invoice_number_prefix' => (string) date('Y'),
        ]);
    }
}
