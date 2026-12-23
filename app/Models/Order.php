<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['user_id', 'invoice_code', 'recipient_name', 'phone', 'address', 'payment_method',
     'total_price', 'status', 'paid_at'];

     protected $casts= [
        'paid_at' => 'datetime',
     ];

     const STATUSES = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'diproses' => 'Diproses',
        'dikirim' => 'Dikirim',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
     ];

     const BADGES = [
        'menunggu_pembayaran' => 'warning',
        'diproses' => 'primary',
        'dikirim' => 'info',
        'selesai' => 'success',
        'dibatalkan' => 'danger',
     ];

     const PAYMENT_METHODS = [
        'cod' => 'COD (bayar ditempat)'
     ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(){
        return self::STATUSES[$this->status];
    }

    public function statusBadge(){
        return self::BADGES[$this->status];
    }

    public function paymentLabel(){
        return self::PAYMENT_METHODS[$this->payment_method];
    }
}
