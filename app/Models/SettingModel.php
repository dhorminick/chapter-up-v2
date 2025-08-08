<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SettingModel extends Model
{
    use HasFactory;
    protected $table = "settings";

    protected $fillable = ["comit_app_widget_id", "comit_app_id", "comit_auth_key", "stripe_pkey", "stripe_skey", "paypal_mode", "paypal_sandbox_cid", "paypal_sandbox_sid", "paypal_live_cid", "paypal_live_sid", "facebook", "instagram", "linkedin"];
}