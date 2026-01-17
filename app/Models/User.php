<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens; // <--- 1. Pastikan baris ini ada

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable; // <--- 2. Tambahkan HasApiTokens di sini

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // ... sisa kode lainnya
}