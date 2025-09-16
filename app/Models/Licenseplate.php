<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LicensePlate extends Model
{
    use HasFactory;

    protected $table = 'new_licenseplate';  // table name

    protected $fillable = [
        'plate_number',   // matches your form + migration
        'owner_name',     // ✅ corrected (was 'name')
        'car_model',
    ];
}
