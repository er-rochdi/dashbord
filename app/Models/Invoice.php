<?php

namespace App\Models;

use App\Enums\InvoiceStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    use SoftDeletes;

    protected $table = 'invoices';

    protected $fillable = [
        'invoice_number',
        'company_id',
        'client_id',
        'invoice_date',
        'amount',
        'due_date',
        'status',
        'notes',
        'pdf_path',
        'month',
    ];

    protected function casts(): array
    {
        return [
            'invoice_date' => 'date',
            'due_date' => 'date',
            'amount' => 'decimal:2',
            'status' => InvoiceStatus::class,
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'client_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(InvoiceItem::class, 'invoice_id');
    }

    public function calculatedAmount(): string
    {
        $total = '0.00';

        foreach ($this->items as $item) {
            $total = bcadd($total, $item->total, 2);
        }

        return $total;
    }

    public function hasAmountDivergence(): bool
    {
        if (! $this->relationLoaded('items')) {
            $this->load('items');
        }

        return bccomp((string) $this->amount, $this->calculatedAmount(), 2) !== 0;
    }
}
