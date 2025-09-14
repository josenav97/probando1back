<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Carbon;
use Illuminate\Http\Request;
use App\Events\SendMessageEvent;
use App\Models\Message;
use App\Models\S_File;
use Validator;

class MessageController extends Controller
{
    public function send_message(Request $request)
    {
        $validator = Validator::make($request->all(), [
                'sender_id' => 'required|integer',
                'receiver_id' => 'required|integer',
                'project_id' => 'required|integer',
                'message_text' => 'required|string|max:255',
                'files.*' => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048', // 2 MB in kilobytes (1 MB = 1024 KB)
        ]);
        
        if ($validator->fails()) {
            return response()->json(['status'=>'error','message'=>$validator->errors()]);
        }
        
        $data = $validator->validated();
$data['message_text'] = strip_tags($data['message_text']);

        $return = [];
        $path = [];
        $currentDateTime = Carbon::now('Asia/Kolkata');
        $data['sent_at'] = $currentDateTime;
        $messsage = Message::create($data);
        foreach ($request->file('files') as $file) {
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('shared/file'), $fileName);
            $fileModel = new S_File();
            $path[] = $fileModel->file_path = '/shared/file/' . $fileName; // Adjust the path as needed
            $fileModel->message_id	= $messsage->id; // Adjust the path as needed
            $fileModel->save();
        }
        broadcast(new SendMessageEvent($data['sender_id'], $data['receiver_id'], $data['message_text'],$path))->toOthers();
        $return['message'] = $messsage['message_text'];
        $return['file_path'] = $path;
        $return['sent_at'] = $messsage['sent_at'];
        return response()->json(['status'=>'success','data'=>$return,'message'=>'message sent successfuly.']);
    }
    public function load_message($sender_id,$receiver_id)
    {
        $messsages = Message::where(['sender_id'=>$sender_id,'receiver_id'=>$receiver_id])->with('file_path')->get()->toarray();
        return response()->json(['status'=>'success','data'=>$messsages,'message'=> false]);
    }
}
