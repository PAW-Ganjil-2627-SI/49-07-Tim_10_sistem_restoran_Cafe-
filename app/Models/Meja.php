<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meja extends Model
{
    // Laravel otomatis menebak "mejas", jadi nama tabel ditulis manual
    protected $table = 'meja';
    public $timestamps = false;

    protected $fillable = ['nomor_meja', 'kapasitas', 'zonasi', 'status'];

    public const KAPASITAS = [2, 4, 8];
    public const ZONASI    = ['Indoor', 'VIP'];
    public const STATUS    = ['Tersedia', 'Terisi', 'Reservasi'];
}
