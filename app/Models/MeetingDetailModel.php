<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeetingDetailModel extends Model
{
    use HasFactory;
    protected $table = "meetingdetail";

    protected $fillable = ["meeting_id","users_id"];
}
