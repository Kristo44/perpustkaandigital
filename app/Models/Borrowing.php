<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use App\Models\Book;

class Borrowing extends Model
{
    protected $fillable = [
        'member_id',
        'user_id',
        'book_id',
        'borrowed_at',
        'borrow_date',
        'returned_at',
        'return_date',
        'status',
        'due_date',
        'fine_amount',
    ];

    protected $attributes = [
        'status' => 'borrowed',
        'fine_amount' => 0,
    ];

    protected $casts = [
        'borrowed_at' => 'datetime',
        'returned_at' => 'datetime',
        'due_date' => 'datetime',
        'fine_amount' => 'integer',
    ];

    public const LOAN_PERIOD_DAYS = 7;
    public const DAILY_FINE = 2000;

    public function member()
    {
        // Use user_id column to relate to Member model
        return $this->belongsTo(Member::class, 'user_id', 'id');
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public static function calculateFine(Carbon $dueDate, ?Carbon $reference = null): int
    {
        $reference = $reference ?: now();

        if ($reference->lessThanOrEqualTo($dueDate)) {
            return 0;
        }

        return $dueDate->diffInDays($reference) * self::DAILY_FINE;
    }

    public function getDueDateAttribute($value)
    {
        if ($value) {
            return $value instanceof Carbon ? $value : Carbon::parse($value);
        }

        return $this->borrowed_at ? $this->borrowed_at->copy()->addDays(self::LOAN_PERIOD_DAYS) : null;
    }

    public function getCurrentFineAttribute(): int
    {
        if ($this->returned_at) {
            return $this->fine_amount ?? 0;
        }

        $dueDate = $this->due_date ?? ($this->borrowed_at ? $this->borrowed_at->copy()->addDays(self::LOAN_PERIOD_DAYS) : null);

        if (!$dueDate) {
            return 0;
        }

        return self::calculateFine($dueDate);
    }

    public function getFineFormattedAttribute(): string
    {
        return 'Rp ' . number_format($this->current_fine, 0, ',', '.');
    }
}
