<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class Delivery extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'tracking_reference',
        'company_id',
        'rider_id',
        'status',
        'receiver_name',
        'receiver_phone',
        'delivery_address',
        'package_description',
        'package_value',
        'amount_to_collect',
    ];

    protected $casts = [
        'company_id' => 'integer',
        'rider_id' => 'integer',
        'package_value' => 'float',
        'amount_to_collect' => 'float',
    ];

    /**
     * Boot the model.
     *
     * @return void
     */
    protected static function booted(): void
    {
        static::addGlobalScope('company_scope', function (Builder $query): void {
            $user = Auth::user();

            // platform_admin sees all deliveries
            if (! $user || $user->role === 'platform_admin') {
                return;
            }

            // All other roles only see deliveries for their own company
            if ($user->company_id) {
                $query->where('company_id', $user->company_id);
            }
        });
    }

    /**
     * Get the company associated with this delivery.
     */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    /**
     * Get the rider assigned to this delivery, if any.
     */
    public function rider(): BelongsTo
    {
        return $this->belongsTo(Rider::class, 'rider_id');
    }
}