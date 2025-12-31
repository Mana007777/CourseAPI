<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AdminNotification extends Model
{
    use HasFactory;

    protected $table = 'admin_notifications';
    protected $fillable = ['send_to','category_id','subject','message','meta'];
    protected $casts = ['meta' => 'array'];
}
