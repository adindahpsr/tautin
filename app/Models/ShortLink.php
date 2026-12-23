<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShortLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'link',
        'encrypted_link',
        'password',
        'code',
        'timezone',
        'creator_ip',
        'hits',
        'scans',
        'expired_at',
        'is_one_time',
        'is_expired',
        'expired_email_sent_at',
        'qr_code',
    ];

    protected $casts = [
        'expired_at' => 'datetime',
        'expired_email_sent_at' => 'datetime',
        'is_one_time' => 'boolean',
        'is_expired' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function visits()
    {
        return $this->hasMany(ShortLinkVisit::class);
    }

    /**
     * Cek apakah tautan diproteksi oleh kata sandi
     */
    public function isPasswordProtected(): bool
    {
        return ! empty($this->password);
    }

    /**
     * Cek apakah tautan sudah kedaluwarsa atau hangus
     */
    public function isExpired(): bool
    {
        if ($this->is_expired) {
            return true;
        }

        if ($this->expired_at && now()->greaterThanOrEqualTo($this->expired_at)) {
            return true;
        }

        if ($this->is_one_time && ($this->hits > 0 || $this->scans > 0)) {
            return true;
        }

        return false;
    }

    /**
     * Mengambil URL asli yang sudah didekripsi (jika dienkripsi)
     */
    public function getDestinationUrl(): ?string
    {
        if ($this->encrypted_link) {
            try {
                return decrypt($this->encrypted_link);
            } catch (\Exception $e) {
                return null;
            }
        }

        return $this->link;
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (ShortLink::where('code', $model->code)->exists()) {
                throw new \Exception('Kode sudah dipakai, coba yang lain!');
            }
        });
    }
}
