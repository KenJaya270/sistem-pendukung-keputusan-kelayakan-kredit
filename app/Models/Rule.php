<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Rule extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'rules';

    protected $fillable = [
        'kode',
        'conditions',
        'result',
    ];
}
