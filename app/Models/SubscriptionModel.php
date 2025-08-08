<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubscriptionModel extends Model
{
    use HasFactory;
    protected $table = "subscriptions";

    protected $fillable = ["user_id","package_id", "subscription_id", "status"];
    public function packages(){
        return $this->belongsTo(PackageModel::class,"package_id");
    }
}
