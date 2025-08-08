<?php

namespace App\Models;
use Laravel\Cashier\Billable;

use Illuminate\Database\Eloquent\Model;

class AdminModel extends Model
{
    use Billable;
protected $table = 'users';

protected $fillable = ["email","username","mobile","city","password","photo"];
}
