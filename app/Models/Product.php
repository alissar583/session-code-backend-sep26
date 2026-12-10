<?php

namespace App\Models;

// use Illuminate\Database\Eloquent\Attributes\Fillable;

use App\Observers\ProductObserver;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UsePolicy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Policies\ProductPolicy;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\Attributes\Translatable;
use Spatie\Translatable\HasTranslations;

#[Fillable(['name', 'description', 'uid', 'user_id'])]
// #[UsePolicy(ProductPolicy::class)]
// #[Translatable('name', 'description')]
#[ObservedBy(ProductObserver::class)]

class Product extends Model implements HasMedia

{
    use HasFactory,InteractsWithMedia;
// Car
    protected $fillable = [
        'name',
        'description',
        'uid',
        'user_id'
    ];

    // public function users()
    // {
    //     return $this->belongsToMany(User::class, 'orders');
    // }

    // public function favorites()
    // {
    //     return $this->belongsToMany(User::class, 'favorites');
    // }


    
    public function users(){
        return $this->belongsToMany(User::class,'orders');

    }
}
