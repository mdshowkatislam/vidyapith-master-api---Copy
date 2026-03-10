<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Auth;

abstract class Base extends Model
{
    // public function findOrCreate($id) {
    //     $model = self::find($id); //Find Model base on ID
    //     if ($model) {
    //         return $model;
    //     }else{
    //         //Else Return a New Instance...
    //     }
    // }

    protected $dates = [
        'created_at',
        'updated_at',
        'created_by', 
        'updated_by',
    ];

    public static function boot()
    {
        parent::boot();

        static::created(function ($model) {
            $model->created_by = Auth::user()->id;
            $model->save();
        });
        
        // Update field update_by with current user id each time model is updated.
        static::updating(function ($model) {
            $model->updated_by = Auth::user()->id;
        });
    }
}