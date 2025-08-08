<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DoctorModel extends Model
{
    use HasFactory;
    protected $table = 'doctor';

    protected $fillable = ["group_id","time","date","name","photo","day"];

    public function doctorname(){
        return $this->belongsTo(GroupModel::class,"group_id");
    }

    public function packagename(){
        return $this->belongsTo(PackageModel::class,"package_id");
    }
}
