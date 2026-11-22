<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'sales';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'invoice_number',
        'total_amount',
        'paid_amount',
        'change_amount',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'total_amount' => 'integer',
        'paid_amount' => 'integer',
        'change_amount' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the sale items for the sale.
     */
    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    /**
     * Get formatted transaction time in WIB (Asia/Jakarta).
     */
    public function formattedTime(): string
    {
        if (! $this->created_at) {
            return '-';
        }

        return Carbon::parse($this->created_at)
            ->timezone('Asia/Jakarta')
            ->translatedFormat('d M Y, H:i') . ' WIB';
    }

    /**
     * Accessor for formatted transaction time in WIB.
     */
    public function getFormattedTimeAttribute(): string
    {
        return $this->formattedTime();
    }

    /**
     * Calculate total items quantity in this sale.
     */
    public function totalQuantity(): int
    {
        if ($this->relationLoaded('items')) {
            return (int) $this->items->sum('quantity');
        }

        return (int) $this->items()->sum('quantity');
    }

    /**
     * Accessor for total quantity.
     */
    public function getTotalQuantityAttribute(): int
    {
        return $this->totalQuantity();
    }

    /**
     * Get the formatted total amount in Rupiah.
     */
    public function getFormattedTotalAmountAttribute(): string
    {
        return rupiah($this->total_amount);
    }

    /**
     * Get the formatted paid amount in Rupiah.
     */
    public function getFormattedPaidAmountAttribute(): string
    {
        return rupiah($this->paid_amount);
    }

    /**
     * Get the formatted change amount in Rupiah.
     */
    public function getFormattedChangeAmountAttribute(): string
    {
        return rupiah($this->change_amount);
    }
}
