<?php

namespace App\Services;

use App\Repositories\UserAccountRepository;

class UserAccountService
{
    private $userAccountRepository;

    public function __construct(UserAccountRepository $userAccountRepository)
    {
        $this->userAccountRepository = $userAccountRepository;
    }

    public function create($data)
    {
        return $this->userAccountRepository->create($data);
    }

    public function update($id, $data)
    {
        return $this->userAccountRepository->update($id, $data);
    }

    public function getById($id)
    {
        return $this->userAccountRepository->getById($id);
    }

    public function getByEmail($email)
    {
        return $this->userAccountRepository->getByEmail($email);
    }

    public function changePassword($caid, $password)
    {
        return $this->userAccountRepository->changePassword($caid, $password);
    }

    public function find($caid, $user_type_id = NULL)
    {
        return $this->userAccountRepository->find($caid, $user_type_id);
    }

    public function findByEmail($email)
    {
        return $this->userAccountRepository->findByEmail($email);
    }

    public function findUser($caid, $user_type_id = NULL)
    {
        return $this->userAccountRepository->findUser($caid, $user_type_id);
    }
    public function findEiin($eiin)
    {
        return $this->userAccountRepository->findEiin($eiin);
    }

    public function findPdsid($pdsid)
    {
        return $this->userAccountRepository->findPdsid($pdsid);
    }

    public function findSuid($suid)
    {
        return $this->userAccountRepository->findSuid($suid);
    }

    public function findIndexNo($index_no)
    {
        return $this->userAccountRepository->findIndexNo($index_no);
    }

    public function otp($caid, $type=null)
    {
        return $this->userAccountRepository->otp($caid, $type);
    }

    // public function sendOtpEmailOrPhone($caid, $type)
    // {
    //     return $this->userAccountRepository->otp($caid);
    // }

    public function phoneNumberFormat($phone)
    {
        return $this->userAccountRepository->phoneNumberFormat($phone);
    }

    public function otpVerify($caid)
    {
        return $this->userAccountRepository->otpVerify($caid);
    }
    public function getUserById($caid)
    {
        return $this->userAccountRepository->getUserById($caid);
    }

    public function otpCountCheck($caid, $otp_count, $date)
    {
        return $this->userAccountRepository->otpCountCheck($caid, $otp_count, $date);
    }

    public function smsLog($eiin, $mobile, $sms_content, $response, $send_user_id)
    {
        return $this->userAccountRepository->smsLog($eiin, $mobile, $sms_content, $response, $send_user_id);
    }


}
