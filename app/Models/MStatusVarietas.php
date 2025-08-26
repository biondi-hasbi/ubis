<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class MStatusVarietas extends Model {
    protected $table = 'm_status_varietas';
    protected $primaryKey = 'id_stat_varietas';
    public $timestamps = false;
    protected $fillable = ['status'];
}
