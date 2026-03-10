<?php

namespace Database\Seeders;

use App\Models\UserPermissionAccessModule;
use Illuminate\Database\Seeder;

class UserPermissionAccessModuleTableSeeder extends Seeder
{
    public function run()
    {
        $usersAccess = [
            [
                'id'             => 1,
                'status'         => 1,
                'uid'            => hexdec(uniqid()),
                'name'           => 'অন্যান্য',
                'description'    => 'অন্যান্য তৈরি বা সম্পাদনা করুন',
                'domain'         => 'https://www.accounts.noipunno.gov.bd',
            ],
            [
                'id'             => 2,
                'uid'            => hexdec(uniqid()),
                'status'         => 1,
                'name'           => 'পারদর্শিতার সূচক',
                'description'    => 'পারদর্শিতার সূচক তৈরি করুন',
                'domain'         => 'https://www.competence.noipunno.gov.bd',
            ],
            [
                'id'             => 3,
                'uid'            => hexdec(uniqid()),
                'status'         => 1,
                'name'           => 'শিক্ষক এবং শিক্ষার্থী',
                'description'    => 'শিক্ষকের ড্যাশবোর্ড',
                'domain'         => 'https://institution.noipunno.gov.bd/',
            ],
            [
                'id'             => 4,
                'uid'            => hexdec(uniqid()),
                'status'         => 1,
                'name'           => 'evaluation',
                'description'    => 'evaluation',
                'domain'         => 'https://evaluation.noipunno.gov.bd/',
            ],
            [
                'id'             => 5,
                'uid'            => hexdec(uniqid()),
                'status'         => 1,
                'name'           => 'Administration',
                'description'    => 'Administration ',
                'domain'         => 'https://administration.noipunno.gov.bd',
            ],
            [
                'id'             => 6,
                'uid'            => hexdec(uniqid()),
                'status'         => 1,
                'name'           => 'Api',
                'description'    => 'Api ',
                'domain'         => 'https://api.noipunno.gov.bd',
            ],
            
        ];

        foreach($usersAccess as $userAccess) {
            UserPermissionAccessModule::create($userAccess);
        }
    }
}
