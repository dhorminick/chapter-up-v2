<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupModel extends Model
{
    use HasFactory;
    protected $table = "groups";

    protected $fillable = ["tital","description","photo"];

    public function doctor(){
        return $this->hasMany(DoctorModel::class,"group_id");
    }

    public function features(){
        return $this->hasMany(FeatureModel::class,"package_id");

    }
}
