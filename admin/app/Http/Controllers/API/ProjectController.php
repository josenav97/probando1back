<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImg;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Auth;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $allprojects = Project::with('projectImgs','seller')->get()->toarray();
        return response()->json(['success'=>true,'data'=> $allprojects]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'nullable|numeric',
            'seller_id' => 'required|numeric',
            'project_name' => 'required|string|max:255',
            'about_project' => 'required|string',
            'project_price' => 'required|numeric',
            'attached_files.*' => 'nullable|file|mimes:jpeg,png,jpg,gif,svg,webp|max:2048', // Adjust the file types and size limit as needed
            'full_amount' => 'nullable|string',
            'status' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }
        $validatedData = $validator->validated();
        unset($validatedData['attached_files']);
        $project = Project::create($validatedData);
        if ($request->hasFile('attached_files')) {
            $uploadedFiles = [];
            $user_id = $request->input('seller_id');
            foreach ($request->file('attached_files') as $file) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(storage_path('app/public/uploads/project_file'), $fileName);
                $path = 'uploads/project_file/' . $fileName;
                $img = ProjectImg::create(['file_path' => $path,'user_id' => Auth::user()->id,'project_id'=>$project->id]);
            }
        }
        $allprojects = Project::whereId($project->id)->with('projectImgs','seller','buyer')->first()->toarray();
        unset($allprojects['atteched_file']);
        return response()->json(['success' => true,'data' => $allprojects, 'message' => 'Data inserted successfully!']);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $project = Project::whereId($project->id)->with('projectImgs','seller','buyer')->first()->toarray();
        unset($project['atteched_file']);
        if ($project && $project['is_delete'] == 0) {
            return response()->json(['success' => true, 'data' => $project]);
        }
        return response()->json(['success' => false, 'message' => 'Project not found or deleted'], 404);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'nullable|numeric',
            'seller_id' => 'nullable|numeric',
            'project_name' => 'nullable|string|max:255',
            'about_project' => 'nullable|string',
            'project_price' => 'nullable|numeric',
            'atteched_file' => 'nullable|string', // Adjust the file size limit as needed
            'full_amount' => 'nullable|string',
            // 'milestone' => 'nullable|string',
            'status' => 'nullable|string',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }
        $validatedData = $validator->validated();
        // $newFiles = $request->file('attached_files'); // Assuming 'attached_files' is the name of the input field for multiple files

        // if ($newFiles) {
        //     $uploadedFiles = [];

        //     foreach ($newFiles as $newFile) {
        //         $fileName = time() . '_' . $newFile->getClientOriginalName();
        //         $newFile->move(storage_path('app/public/uploads'), $fileName);
        //         $path = 'uploads/' . $fileName;
        //         $uploadedFiles[] = $path;
        //     }

        //     // Delete the old files if they exist
        //     foreach ($project->attached_files as $oldFilePath) {
        //         if (File::exists($oldFilePath)) {
        //             File::delete($oldFilePath);
        //         }
        //     }

        //     // Update the file paths in the database
        //     $validatedData['attached_files'] = $uploadedFiles;
        // }

        $project->update($validatedData);
        return response()->json(['success'=>true,'message'=>'data updated successfuly !']);
    }

    public function updateproject(Request $request,$id)
    {
        $project = Project::findOrFail($id);
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|numeric',
            'seller_id' => 'required|numeric',
            'project_name' => 'required|string|max:255',
            'about_project' => 'required|string',
            'project_price' => 'required|numeric',
            'atteched_file' => 'nullable|file', // Adjust the file size limit as needed
            'full_amount' => 'nullable|string',
            'milestone' => 'nullable|string',
            'status' => 'nullable|string',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }
        $validatedData = $validator->validated();
        
        $newFiles = $request->file('attached_files'); // Assuming 'attached_files' is the name of the input field for multiple files

        if ($newFiles) {
            $uploadedFiles = [];

            foreach ($newFiles as $newFile) {
                $fileName = time() . '_' . $newFile->getClientOriginalName();
                $newFile->move(storage_path('app/public/uploads'), $fileName);
                $path = 'uploads/' . $fileName;
                $uploadedFiles[] = $path;
            }

            // Delete the old files if they exist
            // foreach ($project->attached_files as $oldFilePath) {
            //     if (File::exists($oldFilePath)) {
            //         File::delete($oldFilePath);
            //     }
            // }

            // Update the file paths in the database
            $validatedData['attached_files'] = $uploadedFiles;
        }
        $project->update($validatedData);
        return response()->json(['success'=>true,'message'=>'data updated successfuly !']);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $project->update(['is_delete' => ($project->is_delete? 0 : 1)]);
        $message = ($project->is_delete) ? 'Project marked as inactive' : 'Project marked as active';
        return response()->json(['success' => true, 'message' => $message]);
    }

    public function history(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }
        $projectPost = Project::whereSellerId($request->id)->get();
        $projectComplete = Project::whereUserId($request->id)->get();
        return response()->json(['success' => true, 'data' =>[
            'project_posted'=>$projectPost,
            'project_completed'=>$projectComplete,
        ]]);
    }

}
