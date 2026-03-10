<?php

namespace App\Helper;


class UtilsToken {

    public static function getToken($user) {
        $expires_in = 60 * 24 * 90; 
        $expires_in_refresh = 60 * 24 * 150;

        // $rolesJson = json_encode($roles);        // permission array কে json এ convert করো
        // $compressedRole = base64_encode(gzcompress($rolesJson));
        
        // $permissionsJson = json_encode($permissions);        // permission array কে json এ convert করো
        // $compressed = base64_encode(gzcompress($permissionsJson));

        $claims = [
            'name' => @$user->name,
            'email' => @$user->email,
            'phone_no' => @$user->phone_no,
            'caid' => $user->caid,
            'eiin' => @$user->eiin,
            'pdsid' => @$user->pdsid,
            'suid' => @$user->suid,
            // 'role' => $compressedRole,
            // 'permissions' => $compressed,
            'user_type_id' => @$user->user_type_id,
            'upazila_id' => @$user->upazila_id,
            'district_id' => @$user->zila_id,
            'division_id' => @$user->division_id,
            'board_id' => @$user->board_id,
         ];
        
        $token = auth('api')->setTTL($expires_in)->claims($claims)->login($user);
        $refresh_token = auth('api')->setTTL($expires_in_refresh)->claims($claims)->login($user);
        $payload = auth('api')->payload();

        $response = [
            'access_token' => $token,
            'refresh_token' => $refresh_token,
            'expires_in' => $payload('exp'),
        ];
        return $response;
    }
}