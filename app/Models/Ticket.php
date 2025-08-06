<?php

namespace App\Models;

use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'description',
        'status',
        'category_id',
        'created_by'
    ];
    public function status(): Attribute
    {
        return Attribute::make(
            set: fn(TicketStatus $status) => $status->name,
        );
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
