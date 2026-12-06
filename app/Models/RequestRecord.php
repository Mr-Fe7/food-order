<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestRecord extends Model
{
    protected $table = 'orders';

    protected $fillable = ['user_id', 'item_id', 'item_title', 'status', 'delivery_address'];

    public const STATUSES = ['Готовится', 'Передано курьеру', 'Доставлено', 'Отменено'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
