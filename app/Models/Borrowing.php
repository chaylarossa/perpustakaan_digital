<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'book_id',
        'borrow_date',
        'due_date',
        'return_date',
        'status',
        'notes',
        'user_notes',
        'librarian_notes',
        'fine',
        'approved_by',
        'approved_at',
        'rejection_reason',
        'penalty_agreement_accepted',
        'penalty_rate',
        'notification_sent',
        'notification_sent_at',
        'delivery_method_chosen',
        'pickup_method',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'due_date' => 'date',
        'return_date' => 'date',
        'approved_at' => 'datetime',
        'penalty_agreement_accepted' => 'boolean',
        'penalty_rate' => 'decimal:2',
        'notification_sent' => 'boolean',
        'notification_sent_at' => 'datetime',
        'delivery_method_chosen' => 'boolean',
    ];

    /**
     * Get the user that owns the borrowing.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the book that is borrowed.
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
    
    /**
     * Get the admin who approved the borrowing.
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
    
    /**
     * Get the delivery request for the borrowing.
     */
    public function deliveryRequest()
    {
        return $this->hasOne(DeliveryRequest::class);
    }
    
    /**
     * Check if the borrowing is overdue.
     */
    public function isOverdue(): bool
    {
        if ($this->status === 'returned') {
            return false;
        }
        
        return now()->greaterThan($this->due_date);
    }
    
    /**
     * Calculate the fine for overdue borrowings.
     */
    public function calculateFine($finePerDay = 1000): float
    {
        if (!$this->isOverdue()) {
            return 0;
        }
        
        $daysOverdue = now()->diffInDays($this->due_date);
        return $daysOverdue * $finePerDay;
    }
}
