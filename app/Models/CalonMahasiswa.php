<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CalonMahasiswa extends Model
{
    protected $table = 'calon_mahasiswas';
    
    protected $fillable = [
        'user_id',
        'kode_pendaftaran',
        'nik',
        'nama_lengkap',
        'alamat',
        'jenis_kelamin',
        'agama',
        'tempat_lahir',
        'tanggal_lahir',
        'no_hp',
        'lulusan_tahun',
        'email',
        'nama_sekolah',
        'program_studi_id',
        'status',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'program_studi_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class, 'calon_mahasiswa_id');
    }

    public static function generateKodePendaftaran()
    {
        $year = date('Y');
        $lastCode = self::where('kode_pendaftaran', 'like', "PMB-{$year}-%")
                        ->orderBy('kode_pendaftaran', 'desc')
                        ->first();
        
        if ($lastCode) {
            $lastNumber = (int) substr($lastCode->kode_pendaftaran, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }
        
        return "PMB-{$year}-" . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}
