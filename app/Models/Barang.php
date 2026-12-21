<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';

    const CREATED_AT = 'created_at';
    const UPDATED_AT = 'updated_at';

    const BATAS_MENIPIS = 5;

    const KATEGORI = [
        'Makanan',
        'Minuman',
        'Snack',
        'Lainnya',
    ];

    protected $fillable = [
        'kode',
        'nama',
        'kategori',
        'harga',
        'stok',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'stok' => 'integer',
    ];

    public function menipis(): bool
    {
        return (int) $this->stok <= self::BATAS_MENIPIS;
    }
}