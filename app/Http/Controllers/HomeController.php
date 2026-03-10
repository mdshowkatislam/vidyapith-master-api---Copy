<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Teacher;
use App\Models\Institute;

use App\Models\UserAccount;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\UserAccountService;
use Illuminate\Support\Facades\Cookie;


class HomeController extends Controller
{
    private $userAccountService;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(UserAccountService $userAccountService)
    {
        $this->middleware('auth');
        $this->userAccountService = $userAccountService;
    }

    public function institute(Request $request)
    {
        ini_set('max_execution_time', 3600 * 3); // 3600 seconds = 60 * 3 minutes
        set_time_limit(3600 * 3);

        if((int) $request->q !== 1) {
            return "institute not create.";
        }
        request()['is_disabled'] = 1;

       $m_institutes = DB::table('institutes_madrasa_and_remaining_general')
                ->limit(200)
                ->where('institute_source', 'General')
                ->whereNull('role')
                ->get();

       foreach ( $m_institutes as $m_institute) {
            DB::beginTransaction();
            try {
                $i_data = [
                    "eiin" => $m_institute->eiin,
                    'zila_id' => $m_institute->district_id,
                    'upazila_id' => $m_institute->upazilla_id,
                    'year' => date('Y'),
                    "name" => $m_institute->institute_name,
                    "password" => 123456,
                    "phone_no"=>  $m_institute->mobile,
                    'user_type_id' => 3,
                    "role"=> "institute",
                    "permission_access_modules" => []
                ];
                $findEiin = $this->userAccountService->findEiin($m_institute->eiin);
                if(@$findEiin ) {
                    $r_data = [
                        ...(array) $m_institute,
                        'caid' => $findEiin->caid,
                        "role"=> "institute",
                        'uid' => hexdec(uniqid()),
                        "category"=> $m_institute->institute_source,
                        "head_of_institute_mobile"=> $m_institute->mobile,
                        'created_by' => @auth()->user()->caid ?? @auth()->user()->id,
                        'updated_by' => @auth()->user()->caid ?? @auth()->user()->id,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ];
                    $institute = Institute::where('eiin', $findEiin->eiin)->first();
                    if(empty(@$institute)) {
                        unset($r_data['id']);
                        Institute::create($r_data);
                        $this->headTeacher($r_data);
                    }
                } else {
                    $createAccount = $this->userAccountService->create($i_data);
                    $r_data = [
                        ...(array) $m_institute,
                        'caid' => $createAccount->caid,
                        'eiin' => $createAccount->eiin,
                        "role"=> "institute",
                        "category"=> $m_institute->institute_source,
                        "head_of_institute_mobile"=> $m_institute->mobile,
                        'uid' => hexdec(uniqid()),
                        'created_by' => @auth()->user()->caid ?? @auth()->user()->id,
                        'updated_by' => @auth()->user()->caid ?? @auth()->user()->id,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ];
                    unset($r_data['id']);
                    $institute = Institute::where('eiin', $createAccount->eiin)->first();
                    if(empty(@$institute)) {
                        Institute::create($r_data);
                        $this->headTeacher($r_data);
                    }
                }

                DB::table('institutes_madrasa_and_remaining_general')
                ->where('eiin', $m_institute->eiin)
                ->update([
                    'role' => "institute"
                ]);
                DB::commit();
            } catch (Exception $exc) {
                DB::rollback();
            }
       }
       echo 'done';
    }

    public function instituteTechnical(Request $request)
    {
        ini_set('max_execution_time', 3600 * 3); // 3600 seconds = 60 * 3 minutes
        set_time_limit(3600 * 3);

        if((int) $request->q !== 1) {
            return "institute not create.";
        }
        request()['is_disabled'] = 1;

       $m_institutes = DB::table('institutes_madrasa_and_remaining_general')
                ->limit(2)
                ->where('institute_source', 'Technical')
                ->whereNull('role')
                ->get();

       foreach ( $m_institutes as $m_institute) {
            DB::beginTransaction();
            try {
                $i_data = [
                    "eiin" => $m_institute->eiin,
                    'zila_id' => $m_institute->district_id,
                    'upazila_id' => $m_institute->upazilla_id,
                    'year' => date('Y'),
                    "name" => $m_institute->institute_name,
                    "password" => rand(100000, 999999),
                    "phone_no"=>  $m_institute->mobile,
                    'user_type_id' => 3,
                    "role"=> "institute",
                    "permission_access_modules" => [3]
                ];
                $findEiin = $this->userAccountService->findEiin($m_institute->eiin);
                if(@$findEiin ) {
                    $r_data = [
                        ...(array) $m_institute,
                        'caid' => $findEiin->caid,
                        "role"=> "institute",
                        'uid' => hexdec(uniqid()),
                        "category"=> $m_institute->institute_source,
                        "head_of_institute_mobile"=> $m_institute->mobile,
                        'created_by' => @auth()->user()->caid ?? @auth()->user()->id,
                        'updated_by' => @auth()->user()->caid ?? @auth()->user()->id,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ];
                    $institute = Institute::where('eiin', $findEiin->eiin)->first();
                    if(empty(@$institute)) {
                        unset($r_data['id']);
                        Institute::create($r_data);
                        $this->headTeacher($r_data);
                    }
                } else {
                    $createAccount = $this->userAccountService->create($i_data);
                    $r_data = [
                        ...(array) $m_institute,
                        'caid' => $createAccount->caid,
                        'eiin' => $createAccount->eiin,
                        "role"=> "institute",
                        "category"=> $m_institute->institute_source,
                        "head_of_institute_mobile"=> $m_institute->mobile,
                        'uid' => hexdec(uniqid()),
                        'created_by' => @auth()->user()->caid ?? @auth()->user()->id,
                        'updated_by' => @auth()->user()->caid ?? @auth()->user()->id,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ];
                    unset($r_data['id']);
                    $institute = Institute::where('eiin', $createAccount->eiin)->first();
                    if(empty(@$institute)) {
                        Institute::create($r_data);
                        $this->headTeacher($r_data);
                    }
                }

                DB::table('institutes_madrasa_and_remaining_general')
                ->where('eiin', $m_institute->eiin)
                ->update([
                    'role' => "institute"
                ]);
                DB::commit();
            } catch (Exception $exc) {
                DB::rollback();
            }
       }
       echo 'done';
    }
    public function instituteNotEiin(Request $request)
    {
        ini_set('max_execution_time', 3600 * 3); // 3600 seconds = 60 * 3 minutes
        set_time_limit(3600 * 3);

        if((int) $request->q !== 1) {
            return "institute not create.";
        }
        request()['is_disabled'] = 1;

       $m_institutes = DB::table('institutes_madrasa_and_remaining_general')
                ->limit(2)
                // ->where('institute_source', 'General')
                ->whereNull('role')
                ->get();

       foreach ( $m_institutes as $m_institute) {
            DB::beginTransaction();
            try {
                $i_data = [
                    // "eiin" => $m_institute->eiin,
                    'zila_id' => $m_institute->district_id,
                    'upazila_id' => $m_institute->upazilla_id,
                    'year' => date('Y'),
                    "name" => $m_institute->institute_name,
                    "password" => rand(100000, 999999),
                    "phone_no"=>  $m_institute->mobile,
                    'user_type_id' => 3,
                    "role"=> "institute",
                    "permission_access_modules" => ['3']
                ];

                $createAccount = $this->userAccountService->create($i_data);
                    $r_data = [
                        ...(array) $m_institute,
                        'caid' => $createAccount->caid,
                        'eiin' => $createAccount->caid,
                        "role"=> "institute",
                        "has_eiin"=> '0',
                        "category"=> $m_institute->institute_source,
                        "head_of_institute_mobile"=> $m_institute->mobile,
                        'uid' => hexdec(uniqid()),
                        'created_by' => @auth()->user()->caid ?? @auth()->user()->id,
                        'updated_by' => @auth()->user()->caid ?? @auth()->user()->id,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ];
                    unset($r_data['id']);
                    Institute::create($r_data);

                // $findEiin = $this->userAccountService->findEiin($m_institute->eiin);
                // if(@$findEiin ) {
                //     $r_data = [
                //         ...(array) $m_institute,
                //         'caid' => $findEiin->caid,
                //         "role"=> "institute",
                //         'uid' => hexdec(uniqid()),
                //         "category"=> $m_institute->institute_source,
                //         "head_of_institute_mobile"=> $m_institute->mobile,
                //         'created_by' => @auth()->user()->caid ?? @auth()->user()->id,
                //         'updated_by' => @auth()->user()->caid ?? @auth()->user()->id,
                //         'created_at' => Carbon::now(),
                //         'updated_at' => Carbon::now(),
                //     ];
                //     $institute = Institute::where('eiin', $findEiin->eiin)->first();
                //     if(empty(@$institute)) {
                //         unset($r_data['id']);
                //         Institute::create($r_data);
                //         $this->headTeacher($r_data);
                //     }
                // } else {
                //     $createAccount = $this->userAccountService->create($i_data);
                //     $r_data = [
                //         ...(array) $m_institute,
                //         'caid' => $createAccount->caid,
                //         'eiin' => $createAccount->eiin,
                //         "role"=> "institute",
                //         "category"=> $m_institute->institute_source,
                //         "head_of_institute_mobile"=> $m_institute->mobile,
                //         'uid' => hexdec(uniqid()),
                //         'created_by' => @auth()->user()->caid ?? @auth()->user()->id,
                //         'updated_by' => @auth()->user()->caid ?? @auth()->user()->id,
                //         'created_at' => Carbon::now(),
                //         'updated_at' => Carbon::now(),
                //     ];
                //     unset($r_data['id']);
                //     $institute = Institute::where('eiin', $createAccount->eiin)->first();
                //     if(empty(@$institute)) {
                //         Institute::create($r_data);
                //         $this->headTeacher($r_data);
                //     }
                // }

                DB::table('institutes_madrasa_and_remaining_general')
                ->where('id', $m_institute->id)
                ->update([
                    'role' => "institute"
                ]);
                DB::commit();
            } catch (Exception $exc) {
                DB::rollback();
            }
       }
       echo 'done';
    }


    private function headTeacher($data) {
        $data = (object) $data;

        $emis_teacher =  DB::table('emis_teacher')
            ->where('eiin', $data->eiin)
            ->whereIn('designationid', [59, 76])
            ->first();

        $new_data = [
            ...(array) $emis_teacher,
            "eiin" => $data->eiin,
            'zila_id' => $data->district_id,
            'upazila_id' => $data->upazilla_id,
            'year' => date('Y'),
            "name" => @$emis_teacher->fullname ?? @$data->institute_name,
            "password" => 123456,
            "phone_no"=> $data->mobile,
            "index_no"=> @$emis_teacher->indexnumber,
            'user_type_id' => 1,
            "role"=> "institute",
            "permission_access_modules" => [3]
        ];
        unset($new_data['id']);
        $createAccount = $this->userAccountService->create($new_data);
        $r_data = [
            ...(array) $new_data,
            'caid' => $createAccount->caid,
            'eiin' => $createAccount->eiin,
            "role"=> "institute",
            "mobile_no"=> @$data->mobile,
            "name_en"=> @$emis_teacher->fullname,
            "name_bn"=> @$emis_teacher->fullname_bn,
            "fathers_name"=> @$emis_teacher->fathersname,
            "mothers_name"=> @$emis_teacher->mothersname,
            "designation"=> @$emis_teacher->designation,
            "institute_category"=> $data->institute_source,
            "designation_id"=> 76,
            'uid' => hexdec(uniqid()),
            'created_by' => @auth()->user()->caid ?? @auth()->user()->id,
            'updated_by' => @auth()->user()->caid ?? @auth()->user()->id,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];

        unset($r_data['id']);
        unset($r_data['subject']);
        $find_caid = Teacher::where('caid', $createAccount->caid)->first();

        if(empty($find_caid)) {
            Teacher::create($r_data);
            $institute = Institute::where('eiin', $createAccount->eiin)->first();
            $institute->update(['head_caid' => $createAccount->caid]);
        }
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $title = "হোম";
        $userAccount = $this->userAccountService->getById(auth()->user()->caid);
        return view('frontend/dashboard/dashboard')->with(compact('title', 'userAccount'));;
    }

    public function divisionWiseDistrict(Request $request)
    {
        $data['districts'] = DB::connection('mysql2')->table('districts')->select('uid', 'district_name_bn', 'district_name_en')
            ->where('division_id', $request->division_id)
            ->get();

        return response()->json($data);
    }
    public function districtWiseUpazila(Request $request)
    {
        $data['upazilas'] = DB::connection('mysql2')->table('upazilas')->select('uid', 'upazila_name_bn', 'upazila_name_en')
            ->where('district_id', $request->district_id)
            ->get();

        return response()->json($data);
    }
}
