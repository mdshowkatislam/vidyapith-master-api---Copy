<?php

namespace App\Services;

use App\Repositories\NoticeRepository;

class NoticeService
{
    private $noticeRepository;

    public function __construct(NoticeRepository $noticeRepository)
    {
        $this->noticeRepository = $noticeRepository;
    }

    public function list($category = null)
    {
        return $this->noticeRepository->list($category);
    }
}
