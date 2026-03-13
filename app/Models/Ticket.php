<?php

namespace App\Models;

use App\Enums\TicketStatusEnum;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Illuminate\Database\Eloquent\Builder;

class Ticket extends Model implements HasMedia
{
    use InteractsWithMedia;

    public const STATUS_CLASS = TicketStatusEnum::class;

    protected $with = [
        'customer'
    ];

    protected $fillable = [
        'name'
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    #[Scope]
    protected function perPeriod(Builder $query, Carbon $start)
    {
        return $query->where('created_at', '>=', $start->toDateTimeString());
    }
}
