<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayarans';
    
    protected $fillable = [
        'kode_pembayaran',
        'calon_mahasiswa_id',
        'program_studi_id',
        'jumlah_pembayaran',
        'status_pembayaran',
        'metode_pembayaran',
        'tanggal_pembayaran',
        'bukti_pembayaran',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_pembayaran' => 'datetime',
        'jumlah_pembayaran' => 'decimal:2',
    ];

    public function calonMahasiswa()
    {
        return $this->belongsTo(CalonMahasiswa::class, 'calon_mahasiswa_id');
    }

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    public static function generateKodePembayaran()
    {
        $year = date('Y');
        $lastCode = self::where('kode_pembayaran', 'like', "PAY{$year}%")
                        ->orderBy('kode_pembayaran', 'desc')
                        ->first();
        
        if ($lastCode) {
            $lastNumber = (int) substr($lastCode->kode_pembayaran, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return "PAY{$year}" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}
