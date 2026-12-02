<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GurpurabPlan extends Model
{
    protected $table = 'gurpurab_plans';

    protected $fillable = ['gurpurab_name', 'falls_on', 'gurdwara_name', 'nagar_kirtan', 'langar_menu', 'sevadars_needed', 'plan'];

    protected $casts = ['falls_on' => 'date', 'nagar_kirtan' => 'boolean'];
}
