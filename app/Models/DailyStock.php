<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyStock extends Model
{
    public const SHIFTS = ['pagi' => 'Pagi', 'sore' => 'Sore'];

    protected $fillable = [
        'outlet_id', 'stock_item_id', 'user_id', 'tanggal', 'shift',
        'stok_awal', 'tambahan', 'terjual', 'sisa',
    ];

    protected $casts = [
        'tanggal' => 'date',
        'stok_awal' => 'float',
        'tambahan' => 'float',
        'terjual' => 'float',
        'sisa' => 'float',
    ];

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }

    public function item(): BelongsTo
    {
        return $this->belongsTo(StockItem::class, 'stock_item_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Selisih = (stok awal + tambahan) - terjual - sisa.
     * Positif  => stok berkurang tanpa tercatat terjual (minus).
     * Negatif  => sisa lebih banyak dari seharusnya.
     */
    public function getSelisihAttribute(): float
    {
        return round($this->stok_awal + $this->tambahan - $this->terjual - $this->sisa, 2);
    }
}
