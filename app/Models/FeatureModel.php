<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeatureModel extends Model
{
    use HasFactory;
    protected $table = "features";

    protected $fillable = ["package_id","feature"];

    public function packagename(){
        return $this->belongsTo(PackageModel::class,"package_id");
    }
}
