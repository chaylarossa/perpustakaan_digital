<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'member_id',
        'phone_number',
        'address',
        'profile_picture',
        'member_id_requested',
        'member_id_approved',
        'member_id_requested_at',
        'member_id_approved_at',
        'late_return_count',
        'high_penalty_agreement',
        'current_penalty_rate',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'member_id_requested' => 'boolean',
            'member_id_approved' => 'boolean',
            'high_penalty_agreement' => 'boolean',
            'member_id_requested_at' => 'datetime',
            'member_id_approved_at' => 'datetime',
            'current_penalty_rate' => 'decimal:2',
        ];
    }
    
    /**
     * Get the borrowings for the user.
     */
    public function borrowings()
    {
        return $this->hasMany(Borrowing::class);
    }
    
    /**
     * Get the delivery requests for the user.
     */
    public function deliveryRequests()
    {
        return $this->hasMany(DeliveryRequest::class);
    }
    
    /**
     * Get the notifications for the user.
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class)->orderBy('created_at', 'desc');
    }
    
    /**
     * Get unread notifications count
     */
    public function unreadNotificationsCount()
    {
        return $this->notifications()->unread()->count();
    }
    
    /**
     * Check if user is admin.
     */
    public function getIsAdminAttribute(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Check if user is librarian.
     */
    public function isLibrarian(): bool
    {
        return $this->role === 'librarian';
    }

    /**
     * Check if user is member.
     */
    public function isMember(): bool
    {
        return $this->role === 'member';
    }

    /**
     * Generate member ID if not exists
     */
    public function generateMemberId(): void
    {
        if (!$this->member_id && $this->role === 'member') {
            $this->member_id = 'MEM' . str_pad($this->id, 6, '0', STR_PAD_LEFT);
            $this->save();
        }
    }
}
