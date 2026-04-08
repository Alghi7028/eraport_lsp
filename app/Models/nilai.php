<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class nilai extends Model
{
    use HasFactory;
      protected $table = 'nilais';
    protected $fillable = ['walas_id', 'siswa_id', 'matematika', 'indonesia', 'inggris', 'kejuruan', 'pilihan', 'rata_rata'];
    protected $guarded = ['id'];

    public function siswa()
    {
        return $this->belongsTo(siswa::class);
    }

    public function walas()
    {
        return $this->belongsTo(walas::class);
    }
}
