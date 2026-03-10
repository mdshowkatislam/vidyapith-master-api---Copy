<?php

namespace App\Http\Controllers\Api;

use App\Helper\UtilsEkShopSms;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\UserAccount;
use Carbon\Carbon;
use Exception;

use App\Traits\ApiResponser;
use App\Traits\ValidtorMapper;

use App\Services\UserAccountService;
use App\Services\LogService;
use Illuminate\Support\Facades\Hash;

class UserAccountController extends Controller
{
    use ApiResponser, ValidtorMapper;
    private $userAccountService;
    private $logService;

    public function __construct(UserAccountService $userAccountService, LogService $logService)
    {
        $this->userAccountService = $userAccountService;
        $this->logService = $logService;
    }

    /**
    * @OA\Post(
    * * path="/v1/user/account-create",
    *   tags={"[Project CA] account"},
    *   summary="Create Account Project CA App",
    *   operationId="create",
    *   security={{"bearerAuth":{}}},
    *   @OA\Parameter(
    *      name="name",
    *      in="query",
    *      required=true,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="password",
    *      in="query",
    *      required=true,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="phone_no",
    *      in="query",
    *      required=false,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="email",
    *      in="query",
    *      required=false,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="eiin",
    *      in="query",
    *      required=false,
    *      @OA\Schema(
    *           type="number"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="pdsid",
    *      in="query",
    *      required=false,
    *      @OA\Schema(
    *           type="number"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="suid",
    *      in="query",
    *      required=false,
    *      @OA\Schema(
    *           type="number"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="index_no",
    *      in="query",
    *      required=false,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="user_type_id",
    *      in="query",
    *      required=true,
    *      @OA\Schema(
    *           type="number"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="year",
    *      in="query",
    *      required=true,
    *      @OA\Schema(
    *           type="number"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="class_id",
    *      in="query",
    *      required=false,
    *      @OA\Schema(
    *           type="number"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="zila_id",
    *      in="query",
    *      required=false,
    *      @OA\Schema(
    *           type="number"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="upazila_id",
    *      in="query",
    *      required=false,
    *      @OA\Schema(
    *           type="number"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="role",
    *      in="query",
    *      required=false,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *  @OA\Parameter(
    *     name="permission_access_modules[]",
    *     in="query",
    *     description="Permission access modules: eg. 1,2",
    *     required=false,
    *     @OA\Schema(
    *         type="array[]"
    *     )
    *   ),
    *   @OA\Response(
    *      response=200,
    *       description="Success",
    *      @OA\MediaType(
    *           mediaType="application/json",
    *      )
    *   ),
    *   @OA\Response(
    *        response=422,
    *        description="Validation error",
    *    ),
    *   @OA\Response(
    *      response=401,
    *       description="Unauthenticated"
    *   ),
    *   @OA\Response(
    *      response=400,
    *      description="Bad Request"
    *   ),
    *   @OA\Response(
    *      response=404,
    *      description="Not found"
    *   ),
    *      @OA\Response(
    *          response=403,
    *          description="Forbidden"
    *      )
    * )
    * */

    public function create(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required',
            'name' => 'required',
            'user_type_id' => 'required',
        ]);

        if(!empty($request->permission_access_modules) && count(@$request->permission_access_modules) > 0) {
            if(!is_numeric(@$request->permission_access_modules[0])) {
                @$request['permission_access_modules'] = explode(",",@$request->permission_access_modules[0]);
            }
        }

        $user_type_id = @$request->user_type_id;
        if($user_type_id == 1) {
            $validator = Validator::make($request->all(), [
                'eiin' => 'required',
                'year' => 'required|digits:4',
                'password' => 'required',
                'name' => 'required',
                'user_type_id' => 'required',
            ]);
            if(empty($request->permission_access_modules)) {
                @$request['permission_access_modules'] = [0 => "3"];
            }
        } else if($user_type_id == 2)  {
            $validator = Validator::make($request->all(), [
                'eiin' => 'required',
                'year' => 'required|digits:4',
                'class_id' => 'required',
                'password' => 'required',
                'name' => 'required',
                'user_type_id' => 'required',
            ]);
            if(empty($request->permission_access_modules)) {
                @$request['permission_access_modules'] = [0 => "3"];
            }
        } else if($user_type_id == 3)  {
            $validator = Validator::make($request->all(), [
                'zila_id' => 'required_if:is_foreign,0',
                'upazila_id' => 'required_if:is_foreign,0',
                'year' => 'required|digits:4',
                'password' => 'required',
                'name' => 'required',
                'user_type_id' => 'required',
                'is_foreign' => 'required',
            ]);
        } else if ($user_type_id == 4) {
            $this->validate(request(), [
                'name' => 'required',
                'phone_no' => 'required|numeric|bdPhone',
                'zila_id' => 'required',
                'password' => 'required',
                'user_type_id' => 'required',
            ]);
        }

        if ($validator->fails()) {
            return $this->errorResponse($this->Validtor($validator->errors()), 422);
        }
        try {
            $user_type_id = $request->user_type_id;
            if(!empty($request->eiin) && $user_type_id == 3) {
                $userAccount =  $this->userAccountService->findEiin($request->eiin);
                if(@$userAccount->caid) {
                    $userAccount = $this->userAccountService->getById($userAccount->caid);
                    return $this->errorMessage('already exists eiin', $userAccount, Response::HTTP_FOUND);
                }
            } else {
                if(!empty($request->eiin)) {
                    $userAccount = $this->userAccountService->findEiin($request->eiin);
                    if (empty(@$userAccount)) {
                        return $this->errorResponse('Eiin not found', Response::HTTP_FOUND);
                    }
                }
            }

            if(!empty(@$request->pdsid) && empty(@$request->suid) && $user_type_id == 1) {
              $userAccount =  $this->userAccountService->findPdsid($request->pdsid);
              if(@$userAccount->caid) {
                $this->logService->create();
                $this->userAccountService->update($userAccount->caid, $request->all());
                $userAccount = $this->userAccountService->getById($userAccount->caid);
                return $this->successResponse($userAccount, Response::HTTP_OK);
              }
            }

            if(!empty(@$request->suid) && $user_type_id == 2) {
              $userAccount =  $this->userAccountService->findSuid($request->suid);
              if(@$userAccount->caid) {
                $this->logService->create();
                $this->userAccountService->update($userAccount->caid, $request->all());
                $userAccount = $this->userAccountService->getById($userAccount->caid);
                return $this->successResponse($userAccount, Response::HTTP_OK);
              }
            }

            if(!empty(@$request->index_no)) {
              $userAccount =  $this->userAccountService->findIndexNo($request->index_no);
              if(@$userAccount->caid) {
                $userAccount = $this->userAccountService->getById($userAccount->caid);
                return $this->errorMessage('already exists index_no', $userAccount, Response::HTTP_FOUND);
              }
            }

            DB::beginTransaction();
            $createAccount = $this->userAccountService->create([
                'name' => $request->name,
                'phone_no' => @$request->phone_no,
                'email' => @$request->email,
                'eiin' => @$request->eiin,
                'index_no' => @$request->index_no,
                'pdsid' => @$request->pdsid,
                'caid' => @$request->caid,
                'suid' => @$request->suid,
                'class_id' => @$request->class_id,
                'user_type_id' => $request->user_type_id,
                'password' => @$request->password,
                'year' => @$request->year,
                'zila_id' => @$request->zila_id,
                'upazila_id' => @$request->upazila_id,
                'permission_access_modules' => @$request->permission_access_modules,
                'role' => @$request->role,
                'caid' => @$request->caid,
                'is_sms_send' => @$request->is_sms_send,
                'is_foreign' => @$request->is_foreign ?? 0,
            ]);
            $this->logService->create();
            $userAccount = $this->userAccountService->getById($createAccount->caid);
            DB::commit();
            return $this->successResponse($userAccount, Response::HTTP_OK);
        } catch (Exception $exc) {
            DB::rollback();
            // return $this->errorResponse($exc->getMessage(), Response::HTTP_NOT_FOUND);
            return $this->errorResponse('সার্ভারে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।', Response::HTTP_NOT_FOUND);
        }
    }

    /**
    * @OA\Put(
    * * path="/v1/user/account-update/{caid}",
    *   tags={"[Project CA] account"},
    *   summary="Update Account Project CA App",
    *   operationId="update",
    *   security={{"bearerAuth":{}}},
    *   @OA\Parameter(
    *      name="caid",
    *      in="path",
    *      required=true,
    *      @OA\Schema(
    *           type="number",
    *           example="caid or eiin or pdsid or suid"
    *      )
    *   ),
    *   @OA\Parameter(
    *      name="name",
    *      in="query",
    *      required=false,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="phone_no",
    *      in="query",
    *      required=false,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="email",
    *      in="query",
    *      required=false,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="password",
    *      in="query",
    *      required=false,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *   @OA\Response(
    *      response=200,
    *       description="Success",
    *      @OA\MediaType(
    *           mediaType="application/json",
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="role",
    *      in="query",
    *      required=false,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *   @OA\Response(
    *        response=422,
    *        description="Validation error",
    *    ),
    *   @OA\Response(
    *      response=401,
    *       description="Unauthenticated"
    *   ),
    *   @OA\Response(
    *      response=400,
    *      description="Bad Request"
    *   ),
    *   @OA\Response(
    *      response=404,
    *      description="Not found"
    *   ),
    *      @OA\Response(
    *          response=403,
    *          description="Forbidden"
    *      )
    * )
    * */

    public function update(Request $request, $caid = NUll)
    {
        try {
            $userAccount = $this->userAccountService->find($caid);
            $updateAccount = $this->userAccountService->update($userAccount->caid, $request->all());
            $userAccount = $this->userAccountService->getById($updateAccount->caid);
            $this->logService->create();
            return $this->successResponse($userAccount, Response::HTTP_OK);
        } catch (Exception $exc) {
            // return $this->errorResponse($exc->getMessage(), Response::HTTP_NOT_FOUND);
            return $this->errorResponse('সার্ভারে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।', Response::HTTP_NOT_FOUND);
        }
    }


    /**
    * @OA\Get(
    * * path="/v1/user/account-info",
    *   tags={"[Project CA] account"},
    *   summary="Info Account Project CA App",
    *   operationId="info",
    *   security={{"bearerAuth":{}}},
    *   @OA\Response(
    *      response=200,
    *       description="Success",
    *      @OA\MediaType(
    *           mediaType="application/json",
    *      )
    *   ),
    *   @OA\Response(
    *        response=422,
    *        description="Validation error",
    *    ),
    *   @OA\Response(
    *      response=401,
    *       description="Unauthenticated"
    *   ),
    *   @OA\Response(
    *      response=400,
    *      description="Bad Request"
    *   ),
    *   @OA\Response(
    *      response=404,
    *      description="Not found"
    *   ),
    *      @OA\Response(
    *          response=403,
    *          description="Forbidden"
    *      )
    * )
    * */

    public function index()
    {
        try {
            $userAccount = $this->userAccountService->getById(auth()->user()->caid);
            return $this->successResponse($userAccount, Response::HTTP_OK);
        } catch (Exception $exc) {
            return $this->errorResponse("সার্ভারে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।", Response::HTTP_NOT_FOUND);
        }
    }

    public function authAccountInfo(Request $request)
    {
        try {
            $userAccount = $this->userAccountService->getUserById($request->caid);
            return $this->successResponse($userAccount, Response::HTTP_OK);
        } catch (Exception $exc) {
            return $this->errorResponse("এই ইউজার খুঁজে পাওয়া যায়নি।", Response::HTTP_NOT_FOUND);
        }
    }

    /**
    * @OA\Post(
    * * path="/v1/user/account-change-password",
    *   tags={"[Project CA] account"},
    *   summary="Change Password Account Project CA App",
    *   operationId="account-change-password",
    *   security={{"bearerAuth":{}}},
    *  @OA\Parameter(
    *      name="password",
    *      in="query",
    *      required=true,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="password_confirmation",
    *      in="query",
    *      required=true,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *   @OA\Response(
    *      response=200,
    *       description="Success",
    *      @OA\MediaType(
    *           mediaType="application/json",
    *      )
    *   ),
    *   @OA\Response(
    *        response=422,
    *        description="Validation error",
    *    ),
    *   @OA\Response(
    *      response=401,
    *       description="Unauthenticated"
    *   ),
    *   @OA\Response(
    *      response=400,
    *      description="Bad Request"
    *   ),
    *   @OA\Response(
    *      response=404,
    *      description="Not found"
    *   ),
    *      @OA\Response(
    *          response=403,
    *          description="Forbidden"
    *      )
    * )
    * */

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|confirmed|min:6|max:6'
        ]);
        
        if ($validator->fails()) {
            return $this->errorResponse($this->Validtor($validator->errors()), 422);
        }
        try {
            $res = $this->userAccountService->changePassword($request->caid ? $request->caid : auth()->user()->caid, $request->password);
            
            return $this->successResponse('আপনার পিন সফলভাবে আপডেট করা হয়েছে।', Response::HTTP_OK);
        } catch (Exception $exc) {
            return $this->errorResponse("সার্ভারে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।", Response::HTTP_NOT_FOUND);
        }
    }

    /**
    * @OA\Post(
    * * path="/v1/auth/account-otp",
    *   tags={"[Project CA] auth"},
    *   summary="OTP Send Account Project CA App",
    *   operationId="account-otp",
    *  @OA\Parameter(
    *      name="user_type_id",
    *      in="query",
    *      required=true,
    *      @OA\Schema(
    *           type="number"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="caid",
    *      in="query",
    *      required=true,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *   @OA\Response(
    *      response=200,
    *       description="Success",
    *      @OA\MediaType(
    *           mediaType="application/json",
    *      )
    *   ),
    *   @OA\Response(
    *        response=422,
    *        description="Validation error",
    *    ),
    *   @OA\Response(
    *      response=401,
    *       description="Unauthenticated"
    *   ),
    *   @OA\Response(
    *      response=400,
    *      description="Bad Request"
    *   ),
    *   @OA\Response(
    *      response=404,
    *      description="Not found"
    *   ),
    *      @OA\Response(
    *          response=403,
    *          description="Forbidden"
    *      )
    * )
    * */

    public function otp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_type_id' => 'required',
            'caid' => 'required|numeric'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($this->Validtor($validator->errors()), 422);
        }
        try {
            $userAccountFind = $this->userAccountService->find(@$request->caid, $request->user_type_id);

            if(empty($userAccountFind)) {
                return $this->errorResponse('এই ইউজার খুঁজে পাওয়া যায়নি।', Response::HTTP_NOT_FOUND);
            }

            $otp_count_check = $this->userAccountService->otpCountCheck(@$userAccountFind->caid, @$userAccountFind->otp_count, $userAccountFind->otp_date);
            if (!$otp_count_check) {
                return $this->errorResponse('আপনি ওটিপি প্রাপ্তির সর্বোচ্চ সীমা অতিক্রম করেছেন। আগামীকাল পুনরায় চেষ্টা করুন অথবা কাস্টমার সাপোর্টে যোগাযোগ করুন।', Response::HTTP_NOT_FOUND);
            }

            $this->userAccountService->otp(@$userAccountFind->caid, @$request->otp_send_option);
            if(@$request->otp_send_option == 2){
                return $this->successMessage('আপনার ইমেইল এ ওটিপি প্রেরন করা হয়েছে।', Response::HTTP_OK);
            }
            else{
                return $this->successMessage('আপনার মোবাইলে ওটিপি প্রেরণ করা হয়েছে।', Response::HTTP_OK);
            }
        } catch (Exception $exc) {
            return $this->errorResponse('এই ইউজার খুঁজে পাওয়া যায়নি।', Response::HTTP_NOT_FOUND);
        }
    }

    /**
    * @OA\Post(
    * * path="/v1/auth/account-otp-verify",
    *   tags={"[Project CA] auth"},
    *   summary="OTP verify Account Project CA App",
    *   operationId="account-otp-verify",
    *  @OA\Parameter(
    *      name="user_type_id",
    *      in="query",
    *      required=true,
    *      @OA\Schema(
    *           type="number"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="caid",
    *      in="query",
    *      required=true,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="pin",
    *      in="query",
    *      required=true,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *   @OA\Response(
    *      response=200,
    *       description="Success",
    *      @OA\MediaType(
    *           mediaType="application/json",
    *      )
    *   ),
    *   @OA\Response(
    *        response=422,
    *        description="Validation error",
    *    ),
    *   @OA\Response(
    *      response=401,
    *       description="Unauthenticated"
    *   ),
    *   @OA\Response(
    *      response=400,
    *      description="Bad Request"
    *   ),
    *   @OA\Response(
    *      response=404,
    *      description="Not found"
    *   ),
    *      @OA\Response(
    *          response=403,
    *          description="Forbidden"
    *      )
    * )
    * */

    public function otpVerify(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_type_id' => 'required',
            'caid' => 'required',
            'pin' => 'required|min:4'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($this->Validtor($validator->errors()), 422);
        }

        try {
            $userAccountFind = $this->userAccountService->find(@$request->caid, @$request->user_type_id);
            if(empty($userAccountFind)) {
                return $this->errorResponse('এই ইউজার খুঁজে পাওয়া যায়নি।', Response::HTTP_NOT_FOUND);
            }

            // OTP Time expired off. Need to on it in future

            // $timeDifference = strtotime(date($userAccountFind->pin_expire_at)) - strtotime(now());
            // if ($timeDifference < 0) {
            //     return $this->errorResponse('PIN expired', Response::HTTP_NOT_FOUND);
            // }

            if($userAccountFind->pin != $request->pin) {
                return $this->errorResponse('আপনার ওটিপিটি সঠিক নয়।', Response::HTTP_NOT_FOUND);
            }

            $userAccount = $this->userAccountService->otpVerify(@$userAccountFind->caid);
            return $this->successMessage('আপনার মোবাইলে পিন প্রেরণ করা হয়েছে।', Response::HTTP_OK);
        } catch (Exception $exc) {
            return $this->errorResponse('এই ইউজার খুঁজে পাওয়া যায়নি।', Response::HTTP_NOT_FOUND);
        }
    }

    /**
    * @OA\Post(
    * * path="/v1/auth/otp-verify-change-pin",
    *   tags={"[Project CA] auth"},
    *   summary="OTP verify Account Project CA App",
    *   operationId="otp-verify-change-pin",
    *  @OA\Parameter(
    *      name="user_type_id",
    *      in="query",
    *      required=true,
    *      @OA\Schema(
    *           type="number"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="caid",
    *      in="query",
    *      required=true,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="pin",
    *      in="query",
    *      required=true,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *   @OA\Response(
    *      response=200,
    *       description="Success",
    *      @OA\MediaType(
    *           mediaType="application/json",
    *      )
    *   ),
    *   @OA\Response(
    *        response=422,
    *        description="Validation error",
    *    ),
    *   @OA\Response(
    *      response=401,
    *       description="Unauthenticated"
    *   ),
    *   @OA\Response(
    *      response=400,
    *      description="Bad Request"
    *   ),
    *   @OA\Response(
    *      response=404,
    *      description="Not found"
    *   ),
    *      @OA\Response(
    *          response=403,
    *          description="Forbidden"
    *      )
    * )
    * */

    public function otpVerifyChangePin(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'user_type_id' => 'required',
            'caid' => 'required',
            'pin' => 'required|min:4'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($this->Validtor($validator->errors()), 422);
        }

        try {
            $userAccountFind = $this->userAccountService->find(@$request->caid, @$request->user_type_id);
            if(empty($userAccountFind)) {
                return $this->errorResponse('এই ইউজার খুঁজে পাওয়া যায়নি।', Response::HTTP_NOT_FOUND);
            }
            if($userAccountFind->pin != $request->pin) {
                return $this->errorResponse('আপনার ওটিপিটি সঠিক নয়।', Response::HTTP_NOT_FOUND);
            }
            return $this->successMessage('আপনার ওটিপিটি সঠিক।', Response::HTTP_OK);
        } catch (Exception $exc) {
            return $this->errorResponse('এই ইউজার খুঁজে পাওয়া যায়নি।', Response::HTTP_NOT_FOUND);
        }
    }

        /**
    * @OA\Post(
    * * path="/v1/auth/account-change-pin",
    *   tags={"[Project CA] account"},
    *   summary="Change Password Account Project CA App",
    *   operationId="account-change-pin",

    *  @OA\Parameter(
    *      name="password",
    *      in="query",
    *      required=true,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *  @OA\Parameter(
    *      name="password_confirmation",
    *      in="query",
    *      required=true,
    *      @OA\Schema(
    *           type="string"
    *      )
    *   ),
    *   @OA\Response(
    *      response=200,
    *       description="Success",
    *      @OA\MediaType(
    *           mediaType="application/json",
    *      )
    *   ),
    *   @OA\Response(
    *        response=422,
    *        description="Validation error",
    *    ),
    *   @OA\Response(
    *      response=401,
    *       description="Unauthenticated"
    *   ),
    *   @OA\Response(
    *      response=400,
    *      description="Bad Request"
    *   ),
    *   @OA\Response(
    *      response=404,
    *      description="Not found"
    *   ),
    *      @OA\Response(
    *          response=403,
    *          description="Forbidden"
    *      )
    * )
    * */

    public function changePin(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password' => 'required|confirmed|min:6'
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($this->Validtor($validator->errors()), 422);
        }
        if($request->caid){
            $user_account = UserAccount::select('caid')->where('pdsid', $request->caid)->orWhere('caid', $request->caid)->first();
            $caid =$user_account->caid;
        }

        try {
            $this->userAccountService->changePassword($caid, $request->password);
            return $this->successResponse('আপনার পিন সফলভাবে আপডেট করা হয়েছে।', Response::HTTP_OK);
        } catch (Exception $exc) {
            return $this->errorResponse("সার্ভারে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।", Response::HTTP_NOT_FOUND);
        }
    }


    public function sendSmsTeacher($id)
    {
        // ini_set('max_execution_time', 3600);
        // abort_if(Gate::denies('user_account_send_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');
        // $end_id = $id+10;
        for($i=$id; $i < $id+10; $i++){
            $userAccounts = UserAccount::where('user_type_id', 1)
            ->where('zila_id', $i)
            ->where('is_sms_send', 3)
            ->where('role', 'teacher')
            ->whereNotNull('phone_no')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            foreach ($userAccounts as  $account) {
                $password = rand(100000, 999999);

                if ($account->phone_no && !empty($password)) {
                    $abc = UtilsEkShopSms::userAccountInfoSend($account->phone_no, $account, $password);
                    $account->update([
                        'password' => Hash::make($password),
                        'password_changed_at' => null,
                        'is_sms_send' => 1
                    ]);
                }
            }
        }
        return $this->successMessage('আপনার মোবাইলে পিন প্রেরণ করা হয়েছে।', Response::HTTP_OK);
    }

    public function smsLogStore(Request $request){
        $sms_log = $this->userAccountService->smsLog($request->eiin, $request->mobile , $request->sms_content, $request->response, $request->send_user_id);
        return response()->json($sms_log);
    }

}
