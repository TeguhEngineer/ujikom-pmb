<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramStudi extends Model
{
    protected $table = 'program_studis';
    
    protected $fillable = [
        'kode_program_studi',
        'nama_program_studi',
        'fakultas_id',
        'biaya_pendaftaran',
        'kuota_mahasiswa',
    ];

    public function fakultas()
    {
        return $this->belongsTo(Fakultas::class, 'fakultas_id', 'id');
    }

    public function calonMahasiswas()
    {
        return $this->hasMany(CalonMahasiswa::class, 'program_studi_id');
    }
}
