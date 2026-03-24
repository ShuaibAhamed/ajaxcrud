<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{

protected $fillable = [
'name',
'email',
'age',
'qualification_id',
'address'
];

public function qualification()
{
return $this->belongsTo(Qualification::class);
}

public function hobbies()
{
return $this->belongsToMany(Hobby::class);
}

}