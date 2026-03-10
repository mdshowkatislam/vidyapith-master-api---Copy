<?php

namespace App\Traits;

use Illuminate\Support\Facades\DB;

use App\Helper\UtilsProcedures;

trait CreatedCaId
{
    public static function bootCreatedCaId()
    {
        // caid when model is created
         
        static::creating(function ($model) {
            if (!$model->isDirty('created_by')) {
                $user_type_id = $model->user_type_id;
            
                if($user_type_id == 1) {
                    $caid = UtilsProcedures::TeachergenerateCAID($model->user_type_id, $model->eiin, $model->year);
                    $sequential = str_pad(substr($caid, -4), 4, '0', STR_PAD_LEFT);
                    $model->caid = $caid;
                    $model->sequential = $sequential;
                } else if($user_type_id == 2) {
                    $caid = UtilsProcedures::StudentGeneratedCAID($model->user_type_id, $model->eiin, $model->year, $model->class_id);
                    $sequential = str_pad(substr($caid, -4), 4, '0', STR_PAD_LEFT);
                    $model->caid = $caid;
                    $model->sequential = $sequential;
                } else if($user_type_id == 3) {
                    // $caid = UtilsProcedures::InstituteGeneratedCAID($model->user_type_id, $model->zila_id);
                    // $sequential = str_pad(substr($caid, -4), 4, '0', STR_PAD_LEFT);
                    // $model->caid = $caid;
                    // $model->sequential = $sequential;
                    if($model->is_foreign == 1){
                        $caid = UtilsProcedures::InstituteGeneratedCAID($model->user_type_id, '77');
                        $sequential = str_pad(substr($caid, -4), 4, '0', STR_PAD_LEFT);
                    }
                    else{
                        $caid = UtilsProcedures::InstituteGeneratedCAID($model->user_type_id, $model->zila_id);
                        $sequential = str_pad(substr($caid, -4), 4, '0', STR_PAD_LEFT);
                    }
                    $model->caid = $caid;
                    $model->sequential = $sequential;

                } else if($user_type_id == 5){
                    $caid = UtilsProcedures::SikkhaOfficerGeneratedCAID($model->user_type_id, $model->zila_id, $model->phone_no, $model->upazila_id);
                    $sequential = str_pad(substr($caid, -4), 4, '0', STR_PAD_LEFT);
                    $model->caid = $caid;
                    $model->sequential = $sequential;
                } else {
                    $caid = UtilsProcedures::NativeUserGeneratedCAID($model->user_type_id, $model->zila_id, $model->phone_no, $model->upazila_id);
                    $sequential = str_pad(substr($caid, -4), 4, '0', STR_PAD_LEFT);
                    $model->caid = $caid;
                    $model->sequential = $sequential;
                }
            }
        });
    }
}