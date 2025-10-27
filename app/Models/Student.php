<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;  
class Student extends Model
{
    use HasFactory;

    protected $fillable = ['full_name', 'email', 'section_id'];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}

