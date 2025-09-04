<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $table = 'customers';
    protected $primaryKey = 'id_pelanggan';
    protected $fillable = ['nama', 'email', 'telepon', 'alamat'];

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'id_pelanggan');
    }
}
