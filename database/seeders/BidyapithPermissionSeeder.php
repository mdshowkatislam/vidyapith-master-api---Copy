<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BidyapithPermissionSeeder extends Seeder
{
   public function run()
    {
        $permissions = [
            'institute_info',
            'institute_add_edit',
            'student_sms_send',
            'individual_student_sms',
            'teacher_sms_send',
            'individual_teacher_sms',
            'sms_log_report',
            'student_quick_reg',
            'student_reg_excel',
            'designation_list',
            'religion_list',
            'division_list',
            'district_list',
            'upazila_list',

            'branch_access',
            'shift_access',
            'version_access',
            'class_access',
            'class_room_list',
            'section_access',
            'change_section',
            'session_access',
            'group_access',
            'subject_access',
            'class_wise_subject',
            'class_wise_teacher',
            'student_list',
            'student_add',
            'student_details',
            'student_transfer',
            'student_transfer_2nd_step',
            'promotion',
            'qualification',
            'teacher_list',
            'teacher_add',
            'attendence_list',
            'take_attendence',
            'config_attend_list',
            'config_attendence',
            'ai_attendence',
            'face_config',
            'final_xm_list',
            'term_xm_list',
            'class_test_list',
            'weekly_xm_list',
            'bi_weekly_xm_list',
            'monthly_xm_list',
            'assignment_list',
            'mark_distribution_list',
            'mark_dist_edit_mode',
            'result_processing',
            'result_config',
            'result_genreration',
            'view_all_student_result',
            'tabulation_sheet',
            'all_std_tabulation_sheet',

            'inv_category_list',
            'inv_item_list',
            'inv_general_list',
            'inv_library_list',
            'inv_store_list',
            'inv_store_in',
            'inv_store_out',

            'fee_category_list',
            'fee_item_list',
            'cls_wise_fee_amount_list',
            'discount_management_list',
            'late_fee_management_list',
            'student_bill_list',
            'student_bill_details',
            'partial_payment_option',
            'fee_assignment',
            'manual_fees_adjustment',
            
            'payroll_mgt',
        ];

        foreach ($permissions as $permission) {
            DB::table('permissions')->updateOrInsert(
                ['title' => $permission],
                ['updated_at' => now(), 'created_at' => now()]
            );
        }
    }
}
