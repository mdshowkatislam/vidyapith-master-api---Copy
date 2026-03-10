<?php

namespace App\Http\Controllers\Api;

use Exception;
use App\Http\Controllers\Controller;
use App\Models\LandingPageSlider;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Traits\ApiResponser;
use App\Traits\ValidtorMapper;
use App\Services\NoticeService;

class NoticeController extends Controller
{
    use ApiResponser, ValidtorMapper;
    private $noticeService;

    public function __construct(NoticeService $noticeService)
    {
        $this->noticeService = $noticeService;
    }
    public function noticeList(Request $request)
    {
        try {
            $notices = $this->noticeService->list(1);
            return $this->successResponse($notices, Response::HTTP_OK);
        } catch (Exception $exc) {
            // return $this->errorResponse($exc->getMessage(), Response::HTTP_NOT_FOUND);
            return $this->errorResponse('সার্ভারে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।', Response::HTTP_NOT_FOUND);
        }
    }
    public function LandingPageSlider(Request $request)
    {
        try {
            $sliders = LandingPageSlider::where('rec_status', 1)->orderBy('sort_order', 'asc')->get();
            return $this->successResponse($sliders, Response::HTTP_OK);
        } catch (Exception $exc) {
            // return $this->errorResponse($exc->getMessage(), Response::HTTP_NOT_FOUND);
            return $this->errorResponse('সার্ভারে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।', Response::HTTP_NOT_FOUND);
        }
    }
}
