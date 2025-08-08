<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MeetingModel extends Model
{
    use HasFactory;
    protected $table = 'meetings';

    protected $fillable = ["title","date","time","is_active","duration","start_url","group_id","password","join_url","meeting_id"];
}
