<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageModel extends Model
{
    use HasFactory;
    protected $table = "package";

    protected $fillable = ["title","description","price"];

    public function features(){
        return $this->hasMany(FeatureModel::class,"package_id");

    }
    public function subscriptions(){
        return $this->hasMany(SubscriptionModel::class,"package_id");
    }
    public function user(){
        return $this->belongsTo('App\Models\User');
    }
}
