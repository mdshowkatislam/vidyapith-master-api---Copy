<?php

namespace App\Http\Controllers\Auth;

use Exception;
use Carbon\Carbon;
use App\Helper\UtilsToken;
use App\Models\UserAccount;
use App\Services\LogService;
use App\Traits\ApiResponser;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

use App\Traits\ValidtorMapper;
use App\Helper\UtilsPassportToken;

use App\Http\Controllers\Controller;

use App\Services\UserAccountService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ApiAuthController extends Controller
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
     * * path="/v1/auth/login",
     *   tags={"[Project CA] auth"},
     *   summary="Login Project CA App",
     *   operationId="login",
     *   @OA\Parameter(
     *      name="user_type_id",
     *      in="query",
     *      required=true,
     *      @OA\Schema(
     *           type="number",
     *      )
     *   ),
     *   @OA\Parameter(
     *      name="caid",
     *      in="query",
     *      required=true,
     *      @OA\Schema(
     *           type="number",
     *           example="caid or eiin or pdsid or suid"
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

    //Old Login System
    // public function login(Request $request)
    // {
    //     $validator = Validator::make($request->all(), [
    //         'caid' => 'required|string|min:3',
    //         'password' => 'required|min:6',
    //     ]);

    //     if ($validator->fails()) {
    //         return $this->errorResponse($this->Validtor($validator->errors()), 422);
    //     }

    //     try {
    //         $user = $this->userAccountService->find($request->caid, @$request->user_type_id ?? 1);

    //         if (empty($user)) {
    //             return $this->errorResponse('আপনার ইউজার আইডিটি ভুল হয়েছে। অনুগ্রহ করে সঠিক ইউজার দিন।', Response::HTTP_NOT_FOUND);
    //         }

    //         if (@$user->login_allowed != 1) {
    //             return $this->errorResponse('আপনার আইডিটি এই মুহূর্তে সাময়িকভাবে ব্লক রয়েছে।', 400);
    //         }

    //         if (Hash::check($request->password, $user->password)) {
    //             $userAccount = $this->userAccountService->getById($user->caid);
    //             $this->logService->create();
    //             $response = [
    //                 'token_type' => 'Bearer',
    //                 "id"=> $userAccount->id,
    //                 "first_name"=> $userAccount->name,
    //                 "last_name"=> $userAccount->name,
    //                 "email"=> $userAccount->email,
    //                 "email_verified_at"=> $userAccount->email_verified_at,
    //                 "created_at"=> $userAccount->created_at,
    //                 "updated_at"=> $userAccount->updated_at,
    //                 "api_token"=> UtilsToken::getToken($user)['access_token'],
    //                 ...UtilsToken::getToken($user),
    //                 'user' => $userAccount,
    //             ];
    //             return $this->successResponse($response, Response::HTTP_OK);
    //         } else {
    //             return $this->errorResponse('আপনার পিনটি ভুল হয়েছে। অনুগ্রহ করে সঠিক পিনটি দিন।', 200);
    //         }
    //     } catch (Exception $e) {
    //         return $this->errorResponse('সার্ভারে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।', Response::HTTP_NOT_FOUND);
    //     }
    // }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'mobile' => 'required_without:email',
            'email' => 'required_without:mobile',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($this->Validtor($validator->errors()), 422);
        }

        try {
            $user = $this->userAccountService->findByEmail($request->mobile ?? $request->email);

            if (empty($user)) {
                return $this->errorResponse('আপনার ইউজার আইডিটি ভুল হয়েছে। অনুগ্রহ করে সঠিক ইউজার দিন।', Response::HTTP_NOT_FOUND);
            }

            if (@$user->login_allowed != 1) {
                return $this->errorResponse('আপনার আইডিটি এই মুহূর্তে সাময়িকভাবে ব্লক রয়েছে।', 400);
            }

            if (Hash::check($request->password, $user->password)) {
                $userAccount = $this->userAccountService->getByEmail($user->email ?? $user->phone_no);
                $this->logService->create();
                $roles = $userAccount->roles->pluck('title')->unique()->values()->toArray();
                $permissions = $userAccount->roles()
                    ->with('permissions')
                    ->get()
                    ->pluck('permissions')
                    ->flatten()
                    ->pluck('title')
                    ->unique()
                    ->values()
                    ->toArray();

                $response = [
                    'token_type' => 'Bearer',
                    "id"=> $userAccount->id,
                    "caid"=> $user->caid,
                    "first_name"=> $userAccount->name,
                    "last_name"=> $userAccount->name,
                    "email"=> $userAccount->email,
                    "roles"=> $roles,
                    "permissions"=> $permissions,
                    "email_verified_at"=> $userAccount->email_verified_at,
                    "created_at"=> $userAccount->created_at,
                    "updated_at"=> $userAccount->updated_at,
                    "api_token"=> UtilsToken::getToken($user)['access_token'],
                    ...UtilsToken::getToken($user),
                    'user' => $userAccount,
                ];
                return $this->successResponse($response, Response::HTTP_OK);
            } else {
                return $this->errorResponse('আপনার পিনটি ভুল হয়েছে। অনুগ্রহ করে সঠিক পিনটি দিন।', 200);
            }
        } catch (Exception $e) {
            return $this->errorResponse('সার্ভারে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।', Response::HTTP_NOT_FOUND);
        }
    }

    public function verify_token(Request $request)
    {


        $validator = Validator::make($request->all(), [
            'api_token' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->errorResponse($this->Validtor($validator->errors()), 422);
        }

        try {
            $decoded_token = UtilsPassportToken::dirtyDecode($request->api_token);
            if ($decoded_token['valid']) {
                $timeDifference = strtotime(date($decoded_token['expires_at'])) - strtotime(now());
                $user = UserAccount::where('caid', @$decoded_token['user_caid'])->first();
                $institute = UserAccount::where('eiin', $user->eiin)->where('user_type_id',3)->first();

                if (empty($user)) {
                    return $this->errorResponse('আপনার ইউজার আইডিটি ভুল হয়েছে। অনুগ্রহ করে সঠিক ইউজার দিন।', Response::HTTP_NOT_FOUND);
                }

                if ($user->login_allowed != 1) {
                    return $this->errorResponse('আপনার আইডিটি এই মুহূর্তে সাময়িকভাবে ব্লক রয়েছে।', 400);
                }
                if ($timeDifference > 0 && !empty($user->caid)) {
                    $roles = $user->roles->pluck('title')->unique()->values()->toArray();
            

                    $response = [
                        'token_type' => 'Bearer',
                        "id"=> $user->id,
                        "caid"=> $user->caid,
                        "first_name"=> $user->name,
                        "last_name"=> $user->name,
                        "email"=> $user->email,
                        "roles"=> $roles,
                        "email_verified_at"=> $user->email_verified_at,
                        "created_at"=> $user->created_at,
                        "updated_at"=> $user->updated_at,
                        "institute"=> $institute,
                        "api_token"=> UtilsToken::getToken($user)['access_token'],
                    ];
                    return response()->json($response);
                }else{
                    return $this->errorResponse('আপনার টোকেন এক্সপায়ার হয়ে গেছে, অনুগ্রহ করে নতুন টোকেন জেনারেট করুন।', 400);
                }
            }else{
                return $this->errorResponse('অনুগ্রহ করে সঠিক টোকেন দিন।', 400);
            }
        } catch (Exception $e) {
            return $this->errorResponse('সার্ভারে সমস্যা হয়েছে। অনুগ্রহ করে আবার চেষ্টা করুন।', Response::HTTP_NOT_FOUND);
        }
    }

     /**
     * @OA\Post(
     * * path="/v1/auth/refresh-token",
     *   tags={"[Project CA] auth"},
     *   summary="Refresh Token Project CA App",
     *   operationId="refresh",
     *   security={{"bearerAuth":{}}},
     *   @OA\Response(
     *      response=200,
     *      description="Success",
     *      @OA\MediaType(
     *           mediaType="application/json",
     *      )
     *   ),
     *  @OA\Response(
     *     response=422,
     *     description="Validation error",
     *   ),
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

    public function refresh(Request $request)
    {
        try {
            $user =  auth('api')->user();
            $response = [
                'token_type' => 'Bearer',
                ...UtilsToken::getToken($user),
            ];
            return $this->successResponse($response, Response::HTTP_OK);
        } catch (Exception $e) {
            return $this->errorResponse($e->getMessage(), Response::HTTP_NOT_FOUND);
        }
    }


    /**
     * @OA\Post(
     * * path="/v1/auth/logout",
     *   tags={"[Project CA] auth"},
     *   summary="Logout Project CA App",
     *   operationId="logout",
     *   security={{"bearerAuth":{}}},
     *   @OA\Response(
     *      response=200,
     *      description="Success",
     *      @OA\MediaType(
     *           mediaType="application/json",
     *      )
     *   ),
     *  @OA\Response(
     *     response=422,
     *     description="Validation error",
     *   ),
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


    public function logout(Request $request) {
        try {
            $token = $request->user()->token();
            $token->revoke();
            $response = ['message' => 'You have been successfully logged out!'];
            return $this->successResponse($response);
        } catch (Exception $e) {
            return $this->errorResponse("user not found", Response::HTTP_NOT_FOUND);
        }
    }

    public function loginGrant(Request $request)
    {

        exit;
    }

}

