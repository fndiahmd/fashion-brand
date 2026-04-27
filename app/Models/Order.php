<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'order_number', 'subtotal', 'shipping', 'total',
        'status', 'payment_method', 'recipient_name', 'phone',
        'address', 'city', 'province', 'postal_code', 'notes',
    ];

    public function user()  { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }

    public function statusLabel(): string
    {
        return match($this->status) {
            'pending'    => 'Pending',
            'processing' => 'Processing',
            'shipped'    => 'Shipped',
            'completed'  => 'Completed',
            'cancelled'  => 'Cancelled',
            default      => ucfirst($this->status),
        };
    }

    public function statusClass(): string
    {
        return match($this->status) {
            'pending'    => 'status-pending',
            'processing' => 'status-processing',
            'shipped'    => 'status-shipped',
            'completed'  => 'status-completed',
            'cancelled'  => 'status-cancelled',
            default      => '',
        };
    }
}