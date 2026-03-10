<?php

namespace App\Models;
use App\Traits\LogsActivity;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    use HasFactory, LogsActivity;

    protected $primaryKey = 'id';

    protected $fillable = [
        'card_id',
        'file_name',
        'file_path',
        'file_type',
        'uploaded_by',
    ];

    public function card()
    {
        return $this->belongsTo(Card::class, 'card_id', 'card_id');
    }

}
