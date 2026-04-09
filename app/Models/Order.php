<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'invoice_number',
        'customer_number',
        'customer_name',
        'fiscal_data',
        'delivery_address',
        'notes',
        'status',
        'process_name',
        'process_date',
        'evidence_photo',
        'user_id'
    ];

    protected $casts = [
        'process_date' => 'datetime',
    ];

    /**
     * Relación: Una orden pertenece a un usuario (empleado).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}