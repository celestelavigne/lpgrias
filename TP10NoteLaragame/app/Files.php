<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Files extends Model
{
  protected $table = 'Files';
  protected $primaryKey = 'id';
  public $timestamps = false;
}
