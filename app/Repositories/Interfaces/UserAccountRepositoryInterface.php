<?php

namespace App\Repositories\Interfaces;

interface UserAccountRepositoryInterface
{
    public function create($data);
    
    public function getById($id); 

    public function update($id, $data); 

    public function changePassword($caid, $password); 

    public function find($caid, $user_type_id); 

    public function findEiin($eiin); 

    public function findPdsid($pdsid); 

    public function findSuid($suid); 

    public function findIndexNo($suid); 

    public function otp($caid, $type); 

    public function otpVerify($caid); 


}
