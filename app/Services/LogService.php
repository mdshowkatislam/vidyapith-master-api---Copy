<?php

namespace App\Services;

use App\Repositories\LogRepository;

class LogService
{
    private $logRepository;

    public function __construct(LogRepository $logRepository)
    {
        $this->logRepository = $logRepository;
    }

    public function create()
    {
        return $this->logRepository->create();
    }
}
