<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Relasi role
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    // Transaksi yang diajukan user
    public function submittedTransactions()
    {
        return $this->hasMany(StockTransaction::class, 'submitted_by');
    }

    // Transaksi yang disetujui user
    public function approvedTransactions()
    {
        return $this->hasMany(StockTransaction::class, 'approved_by');
    }

    // Riwayat aktivitas user
    public function auditLogs()
    {
        return $this->hasMany(AuditLog::class);
    }
}
