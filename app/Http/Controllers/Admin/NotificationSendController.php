<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notice;
use App\Models\User;
use Auth;
use Illuminate\Http\Request;


class NotificationSendController extends Controller
{
    public function sendNotice()
    {
        return view('admin.send_notice.index');
    }

    public function sendNotification(Request $request)
    {
        $serverApiKey = env('FCM_SERVER_KEY');

        $data = [
            "to" => "/topics/all",
            "notification" => [
                "title" => $request->title,
                "body" => $request->body,
            ]
        ];
        $dataString = json_encode($data);
        $headers = [
            'Authorization: key=' . $serverApiKey,
            'Content-Type: application/json',
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://fcm.googleapis.com/fcm/send');
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $dataString);

        $response = curl_exec($ch);

        $store_notice = new Notice();
        $store_notice->category = 1;
        $store_notice->title = $request->title;
        $store_notice->short_description = $request->body;
        $store_notice->long_description = $request->body;
        $store_notice->save();

        return redirect()->back()->with('success', 'Notice sent successfully');
    }
    
    public function updateDeviceToken(Request $request)
    {
        Auth::user()->device_token = $request->token;
        Auth::user()->save();
        return response()->json(['Token successfully stored.']);
    }

}
