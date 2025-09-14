<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProjectImg;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;


class ProjectImgController extends Controller
{
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'file' => 'required|file', // Adjust the file size limit as needed
            'user_id' => 'required|numeric', // Adjust the file size limit as needed
            'project_id' => 'required|numeric', // Adjust the file size limit as needed
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }

        $file = $request->file('file');
        $data = array();
        if ($file) {
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(storage_path('app/public/uploads/project_file'), $fileName);
            $path = 'uploads/project_file/' . $fileName;
            $data['file_path'] = $path;
            $data['project_id'] = $request->project_id;
            $data['user_id'] = $request->user_id;
        }
        $img = ProjectImg::create($data);
        return response()->json(['success' => true, 'data' => $img, 'message' => 'file uploaded successfully!']);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $idArray = json_decode($id, true);
        $imgList = ProjectImg::whereIn('id', $idArray)->select('file_path')->get()->toArray();
        return response()->json(['success' => true, 'files' => $imgList]);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $img = ProjectImg::find($id);
        if (!$img) {
            return response()->json(['success' => true, 'message' => 'file not found!']);
        }
        Storage::disk('public')->delete($img->file_path);
        $img->delete();
        return response()->json(['success' => true, 'message' => 'file deleted successfully!']);
    }
}
