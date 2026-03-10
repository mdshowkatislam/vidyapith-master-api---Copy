<?php

namespace App\Repositories;

use App\Repositories\Interfaces\LogRepositoryInterface;

use App\Models\Log;

class LogRepository implements LogRepositoryInterface
{
    public function __construct()
    {
        //
    }
    public function create()
    {
        
        $body = request()->all();
        $headers = request()->headers->all();
        if(!empty($body['password'])) {
            unset($body['password']);
        }
        if(!empty($body['_token'])) {
            unset($body['_token']);
        }
        if(!empty($headers['cookie'])) {
            unset($headers['cookie']);
        }   
        if(!empty($headers['authorization'])) {
            unset($headers['authorization']);
        }   
        $data['method'] = request()->method();
        $data['url'] = request()->url();
        $data['remote_address'] = request()->getClientIp(true);
        $data['body'] = json_encode($body, true);
        $data['headers'] = json_encode($headers, true);
        
        $log = Log::create($data);
        return $log;
    }
}
