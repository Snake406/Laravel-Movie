<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producer extends Model
{
        use HasFactory;
        protected $fillable = ['producer_first_name','producer_last_name','producer_date_at_birth','producer_salary','producer_email','production_company_id'];

        public function movie(){
        //One genre has many movies
        //to many
        return $this->hasMany(Movie::class);
    }
        public function production_company(){
        return $this->belongsTo(ProductionCompany::class);
    }
}
