<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceDetail extends Model
{
    /** @use HasFactory<\Database\Factories\InvoiceDetailFactory> */
    use HasFactory;

    protected $fillable = [
        'invoice_id',
        'book_id',
        'book_title',
        'book_price',
        'quantity'
    ];
}
