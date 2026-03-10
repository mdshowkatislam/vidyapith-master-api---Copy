<?php

namespace App\Helper;

class UtilsRedis
{

    public static function user_accounts($caid)
    {
        return "user_accounts_" . $caid;
    }

    public static function user_account_find($caid)
    {
        return "user_accounts_find_" . $caid;
    }

    public static function user_find_eiin($eiin)
    {
        return "user_accounts_find_eiin_" . $eiin;
    }

    public static function user_find_pdsid($pdsid)
    {
        return "user_accounts_find_pdsid_" . $pdsid;
    }

    public static function user_find_suid($suid)
    {
        return "user_accounts_find_suid_" . $suid;
    }

    public static function user_find_index_no($index_no)
    {
        return "user_accounts_find_index_no_" . $index_no;
    }

}
