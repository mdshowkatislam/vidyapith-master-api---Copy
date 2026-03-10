<?php

namespace App\Repositories;

use App\Models\Notice;

class NoticeRepository{
    public function __construct(){}

    public function list($category)
    {
        if($category){
            $notices = Notice::select('category', 'title', 'short_description', 'long_description')
                    ->where('category', $category)
                    ->where('rec_status', 1)
                    ->get();
        }
        else{
            $notices = Notice::select('category', 'title', 'short_description', 'long_description')
                    ->where('category', $category)
                    ->where('rec_status', 1)
                    ->get();
        }
        return $notices;
    }
}
