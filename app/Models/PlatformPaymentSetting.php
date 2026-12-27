<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PlatformPaymentSetting extends Model
{
    protected $fillable = [
        'bank_name',
        'account_name',
        'account_number',
        'bank_code_or_sort_code',
        'support_email',
        'whatsapp_number',
        'payment_instructions',
        'updated_by',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    /**
     * Get the singleton/platform-wide settings instance.
     *
     * @return \App\Models\PlatformPaymentSetting
     */
    public static function current()
    {
        $settings = static::first();

        if (! $settings) {
            $settings = static::create([]);
        }

        return $settings;
    }

    /**
     * Invalidate the cached settings instance on save.
     *
     * @return bool
     */
    public function save(array $options = []): bool
    {
        $result = parent::save($options);

        // Clear any cached config / cache key if needed
        // if ($result) {
        //     Cache::tags(['platform_payment_settings'])->flush();
        // }

        return $result;
    }
}