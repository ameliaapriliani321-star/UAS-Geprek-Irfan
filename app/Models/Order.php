<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Order extends Model
{
    public const JENIS = ['dine_in' => 'Makan di tempat', 'online' => 'Order online'];
    public const STATUS_BELUM = 'belum_disiapkan';
    public const STATUS_SELESAI = 'selesai_disiapkan';

    protected $fillable = [
        'outlet_id', 'user_id', 'nomor_pesanan', 'jenis', 'nama_pelanggan', 'catatan',
        'status', 'status_diperbarui_at', 'status_diperbarui_oleh',
        'kesesuaian', 'catatan_pemeriksaan', 'diperiksa_oleh', 'diperiksa_at',
    ];

    protected $casts = [
        'status_diperbarui_at' => 'datetime',
        'diperiksa_at' => 'datetime',
    ];

    /** Pesanan pada satu tanggal (default: hari ini). */
    public function scopeTanggal(Builder $query, $tanggal = null): Builder
    {
        return $query->whereDate('orders.created_at', $tanggal ?? today());
    }

    /**
     * Ringkasan penjualan satu outlet pada satu tanggal, dihitung otomatis
     * dari pesanan yang sudah dicatat (tidak perlu hitung manual).
     */
    public static function ringkasanHarian(int $outletId, $tanggal = null): object
    {
        $tanggal = $tanggal ?? today();

        $baris = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.outlet_id', $outletId)
            ->whereDate('orders.created_at', $tanggal)
            ->selectRaw("COUNT(DISTINCT orders.id) as jml_pesanan,
                COALESCE(SUM(order_items.jumlah), 0) as jml_porsi,
                COALESCE(SUM(order_items.jumlah * order_items.harga), 0) as total,
                COALESCE(SUM(CASE WHEN orders.jenis = 'dine_in' THEN order_items.jumlah * order_items.harga ELSE 0 END), 0) as total_dine_in,
                COALESCE(SUM(CASE WHEN orders.jenis = 'online' THEN order_items.jumlah * order_items.harga ELSE 0 END), 0) as total_online")
            ->first();

        $menu = DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('menus', 'menus.id', '=', 'order_items.menu_id')
            ->where('orders.outlet_id', $outletId)
            ->whereDate('orders.created_at', $tanggal)
            ->groupBy('menus.id', 'menus.nama')
            ->orderByDesc(DB::raw('SUM(order_items.jumlah)'))
            ->selectRaw('menus.nama, SUM(order_items.jumlah) as qty, SUM(order_items.jumlah * order_items.harga) as subtotal')
            ->get();

        $kasMasuk = (int) DB::table('cash_entries')
            ->where('outlet_id', $outletId)
            ->whereDate('tanggal', $tanggal)
            ->where('jenis', 'masuk')
            ->sum('jumlah');

        $total = (int) $baris->total;

        return (object) [
            'tanggal' => \Carbon\Carbon::parse($tanggal),
            'jml_pesanan' => (int) $baris->jml_pesanan,
            'jml_porsi' => (int) $baris->jml_porsi,
            'total' => $total,
            'total_dine_in' => (int) $baris->total_dine_in,
            'total_online' => (int) $baris->total_online,
            'menu' => $menu,
            'kas_masuk' => $kasMasuk,
            'belum_dicatat_kas' => max(0, $total - $kasMasuk),
        ];
    }

    public function outlet(): BelongsTo
    {
        return $this->belongsTo(Outlet::class);
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pemeriksa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diperiksa_oleh');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getTotalAttribute(): int
    {
        return (int) $this->items->sum(fn ($i) => $i->jumlah * $i->harga);
    }

    public function getJenisLabelAttribute(): string
    {
        return self::JENIS[$this->jenis] ?? $this->jenis;
    }

    public function getStatusLabelAttribute(): string
    {
        return $this->status === self::STATUS_SELESAI ? 'Selesai disiapkan' : 'Belum disiapkan';
    }

    public function isSelesai(): bool
    {
        return $this->status === self::STATUS_SELESAI;
    }
}
