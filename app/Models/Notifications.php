<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifications extends Model
{
    protected $table = 'notifications';

    protected $primaryKey = 'id';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'type',
        'message',
        'url',
        'from_user',
        'to_user',
        'seen',
        'seen_by',
        'campus_id',
        'created_on',
        'created_by',
        'modified_on',
        'modified_by',
    ];
}
