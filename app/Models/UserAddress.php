<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserAddress extends Model
{
    protected $table = 'user_addresses';

    protected $fillable = [
        'user_id', 'first_name', 'last_name', 'street', 'city',
        'state', 'zip', 'country', 'phone',
        'is_default', 'is_active'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
