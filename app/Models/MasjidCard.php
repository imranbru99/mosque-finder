<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasjidCard extends Model
{
    protected $table = 'masjid_cards';

    protected $fillable = ['masjid_name', 'city_name', 'jumuah_time', 'sisters_space', 'madhhab', 'visited_on', 'directions'];

    protected $casts = ['sisters_space' => 'boolean', 'visited_on' => 'date'];
}
