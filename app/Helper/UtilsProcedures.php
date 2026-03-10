<?php

namespace App\Helper;

use App\Models\UserAccount;
use Illuminate\Support\Facades\DB;

class UtilsProcedures
{

    public static function InstituteGeneratedCAID($user_type, $zilaId)
    {
        $zilaId = str_pad($zilaId, 2, '0', STR_PAD_LEFT);

        $userAccount = DB::table('user_accounts')
            ->where('user_type_id', $user_type)
            // ->where('zila_id', $zilaId)
            // ->orderBy('sequential', 'desc')
            ->where('caid','like', $user_type. $zilaId. '%')
            ->orderBy('caid', 'desc')
            ->first();

        if (!$userAccount) {
            $generatedCAID = $user_type . $zilaId . '0001';
        } else {
            $generatedCAID = $userAccount->caid + 1;
        }

        // OLD System
        // if (!$userAccount) {
        //     $generatedCAID = $user_type . str_pad($zilaId, 2, '0', STR_PAD_LEFT) . '0001';
        // } else {
        //     $sequentialIncrement = $userAccount->sequential + 1;
        //     $generatedCAID = $user_type .  str_pad($zilaId, 2, '0', STR_PAD_LEFT) . str_pad($sequentialIncrement, 4, '0', STR_PAD_LEFT);
        // }

        return $generatedCAID;
    }

    public static function TeachergenerateCAID($user_type, $institute_eiin, $joining_year)
    {
        // Retrieve the last record that matches the given conditions
        $userAccount = DB::table('user_accounts')
            ->where('user_type_id', $user_type)
            ->where('eiin', $institute_eiin)
            ->where('year', $joining_year)
            ->orderBy('id', 'desc')
            ->first();

        if (!$userAccount) {
            // If no matching record is found, generate CAID with '0001'
            $generatedCAID = $user_type . $institute_eiin . $joining_year . '0001';
            $sequential_increment = 1;
        } else {
            // If a matching record is found, increment the sequential number
            $sequential_increment = $userAccount->sequential + 1;
            $generatedCAID = $user_type . $institute_eiin . $joining_year . str_pad($sequential_increment, 4, '0', STR_PAD_LEFT);
        }

        // Ensure uniqueness by checking if CAID exists and incrementing if needed
        $maxAttempts = 100;
        $attempts = 0;
        while ($attempts < $maxAttempts) {
            $exists = DB::table('user_accounts')
                ->where('caid', $generatedCAID)
                ->exists();
            
            if (!$exists) {
                break;
            }
            
            $sequential_increment++;
            $generatedCAID = $user_type . $institute_eiin . $joining_year . str_pad($sequential_increment, 4, '0', STR_PAD_LEFT);
            $attempts++;
        }

        return $generatedCAID;
    }

    public static function StudentGeneratedCAID($user_type, $institute_eiin, $joining_year, $student_class)
    {
        $userAccount = DB::table('user_accounts')
            ->where('user_type_id', $user_type)
            ->where('eiin', $institute_eiin)
            ->where('year', $joining_year)
            ->where('class_id', $student_class)
            ->orderBy('id', 'desc')
            ->first();

        if (!$userAccount) {
            // CAID is null, generate a new one
            $generatedCAID = $user_type . $institute_eiin . $joining_year . $student_class . '0001';
        } else {
            // CAID exists, increment the sequential value
            $sequentialIncrement = $userAccount->sequential + 1;
            $generatedCAID = $user_type . $institute_eiin . $joining_year . $student_class . str_pad($sequentialIncrement, 4, '0', STR_PAD_LEFT);
        }

        return $generatedCAID;
    }

    public static function NativeUserGeneratedCAID($user_type = 4, $zilaId = 0, $phoneNo = null, $upa_zilaId = null)
    {
        $userAccount = DB::table('user_accounts')
            ->where('user_type_id', $user_type)
            ->where('zila_id', $zilaId)
            ->where(function ($query) use ($upa_zilaId) {
                if (!empty($upa_zilaId)) {
                    $query->where('upazila_id', $upa_zilaId);
                }
            })
            ->orderBy('id', 'desc')
            ->first();

        if ($userAccount === null) {
            if (!empty($upa_zilaId)) {
                $generatedCAID = $user_type . str_pad($zilaId, 2, '0', STR_PAD_LEFT) . str_pad($upa_zilaId, 3, '0', STR_PAD_LEFT) . '0001';
            } else {
                $generatedCAID = $user_type . str_pad($zilaId, 2, '0', STR_PAD_LEFT) . '0001';
            }
        } else {
            $sequentialIncrement = $userAccount->sequential + 1;
            if (!empty($upa_zilaId)) {
                $generatedCAID = $user_type . str_pad($zilaId, 2, '0', STR_PAD_LEFT) . str_pad($upa_zilaId, 3, '0', STR_PAD_LEFT) . str_pad($sequentialIncrement, 4, '0', STR_PAD_LEFT);
            } else {
                $generatedCAID = $user_type . str_pad($zilaId, 2, '0', STR_PAD_LEFT) . str_pad($sequentialIncrement, 4, '0', STR_PAD_LEFT);
            }
        }

        return $generatedCAID;
    }
    public static function SikkhaOfficerGeneratedCAID($user_type = 5, $zilaId = 0, $phoneNo = null, $upa_zilaId = null)
    {
        $userAccount = DB::table('user_accounts')
            ->where('user_type_id', $user_type)
            ->where('zila_id', $zilaId)
            ->where(function ($query) use ($upa_zilaId) {
                if (!empty($upa_zilaId)) {
                    $query->where('upazila_id', $upa_zilaId);
                }
            })
            ->orderBy('id', 'desc')
            ->first();

        if ($userAccount === null) {
            if (!empty($upa_zilaId)) {
                $generatedCAID = $user_type . str_pad($upa_zilaId, 3, '0', STR_PAD_LEFT) . '0001';
                // $generatedCAID = $user_type . str_pad($zilaId, 2, '0', STR_PAD_LEFT) . str_pad($upa_zilaId, 3, '0', STR_PAD_LEFT) . '0001';
            } else {
                $generatedCAID = $user_type . str_pad($zilaId, 2, '0', STR_PAD_LEFT) . '0001';
            }
        } else {
            $sequentialIncrement = $userAccount->sequential + 1;
            if (!empty($upa_zilaId)) {
                $generatedCAID = $user_type . str_pad($upa_zilaId, 3, '0', STR_PAD_LEFT) . str_pad($sequentialIncrement, 4, '0', STR_PAD_LEFT);
            } else {
                $generatedCAID = $user_type . str_pad($zilaId, 2, '0', STR_PAD_LEFT) . str_pad($sequentialIncrement, 4, '0', STR_PAD_LEFT);
            }
        }
        return $generatedCAID;
    }
}
