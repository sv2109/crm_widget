<?php

namespace App\Models;

use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Ticket extends Model implements HasMedia
{
    /** @use HasFactory<\Database\Factories\TicketFactory> */
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'customer_id',
        'subject',
        'message',
        'status',
        'answered_at',
    ];

    protected $casts = [
        'answered_at' => 'datetime',
        'status' => TicketStatus::class,
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('attachments')
            ->useDisk('public');
    }

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        return $query
            ->when($filters['status'] ?? null, function (Builder $query, $status) {
                $query->where('status', $status);
            })
            ->when($filters['name'] ?? null, function (Builder $query, $name) {
                $query->whereHas('customer', function (Builder $query) use ($name) {
                    $query->where('name', 'like', '%'.$name.'%');
                });
            })
            ->when($filters['email'] ?? null, function (Builder $query, $email) {
                $query->whereHas('customer', function (Builder $query) use ($email) {
                    $query->where('email', 'like', '%'.$email.'%');
                });
            })
            ->when($filters['phone'] ?? null, function (Builder $query, $phone) {
                $query->whereHas('customer', function (Builder $query) use ($phone) {
                    $query->where('phone', 'like', '%'.$phone.'%');
                });
            })
            ->when($filters['date_from'] ?? null, function (Builder $query, $dateFrom) {
                $query->where('created_at', '>=', $dateFrom);
            })
            ->when($filters['date_to'] ?? null, function (Builder $query, $dateTo) {
                $query->where('created_at', '<=', $dateTo);
            });
    }

    public function scopeCreatedLastDay(Builder $query): Builder
    {
        return $query->where('created_at', '>=', Carbon::now()->subDay());
    }

    public function scopeCreatedLastWeek(Builder $query): Builder
    {
        return $query->where('created_at', '>=', Carbon::now()->subWeek());
    }

    public function scopeCreatedLastMonth(Builder $query): Builder
    {
        return $query->where('created_at', '>=', Carbon::now()->subMonth());
    }
}
