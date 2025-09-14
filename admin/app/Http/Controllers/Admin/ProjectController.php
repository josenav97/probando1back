<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Project;
use App\Models\PaymentDetail;
use App\Models\ProjectImg;
use App\Models\Milestone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    public function __construct()
    {
        if ($this->middleware('auth:admin')) {
            $this->middleware('permission:create-project|edit-project|delete-project', ['only' => ['index','show']]);
            $this->middleware('permission:create-project', ['only' => ['create','store']]);
            $this->middleware('permission:edit-project', ['only' => ['edit','update']]);
            $this->middleware('permission:delete-project', ['only' => ['destroy']]);
            $this->middleware('permission:running-project', ['only' => ['running']]);
            $this->middleware('permission:panding-project', ['only' => ['panding']]);
            $this->middleware('permission:complete-project', ['only' => ['complete']]);
        }
    }
    //
     /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "All Project";
        $allprojects = Project::paginate(10);
        return view('admin.projects.index',compact('allprojects','title'));
    }

    public function create()
    {
        $title = " Project";
        $users = User::where('type','seller')->get();
        return view('admin.projects.create',compact('users','title'));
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
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $validatedData = $validator->validated();
        unset($validatedData['attached_files']);
        dd($request->all());
        $project = Project::create($validatedData);

        foreach ($request->milestone_title as $k => $input) 
        {
            $data = [];
            $data['milestone_title'] = $input;
            $data['project_id'] = $project->id;
            $data['amount'] = $request->amount[$k];
            $data['start_date'] = $request->start_date[$k];
            $data['end_date'] = $request->end_date[$k];
            $data['status'] = 'create';
            $data['milestone_number'] = $k+1;

            $validator = Validator::make($data, [
                'milestone_title' => 'required|string',
                'project_id' => 'required|integer',
                'amount' => 'required|numeric',
                'start_date' => 'required|date',
                'end_date' => 'required|date|after:start_date',
                'status' => 'required|string',
                'milestone_number' => 'required',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator)->withInput();
            }
            
            $validatedData = $validator->validated();
    
            $record = Milestone::create($validatedData);
        }
        if ($request->hasFile('attached_files')) {
            $uploadedFiles = [];
            $user_id = $request->input('seller_id');
            foreach ($request->file('attached_files') as $file) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(storage_path('app/public/uploads/project_file'), $fileName);
                $path = 'uploads/project_file/' . $fileName;
                $img = ProjectImg::create(['file_path' => $path,'user_id' => $user_id,'project_id'=>$project->id]);
            }
        }
        return redirect()->route('admin.projects.index')->with('success', 'Data inserted successfully!');
    }

    public function edit(Project $project)
    {
        $title = " Project";
        $users = User::where('type','seller')->get();
        if ($project) {
            $files = projectImg::whereIn('id',json_decode($project->atteched_file)?:array())->get();
            $project['atteched_file'] = $files;
            return view('admin.projects.edit',compact('users','title','project'));
        }
        return bacK()->with(['error'=>'Something went wrong!']);
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $project = ($project->is_delete == 0)?$project:null;
        if ($project) {
            return view('admin.projects.view',compact('project'));
        }
        return bacK()->with(['error'=>'Something went wrong!']);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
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
            return redirect()->back()->withErrors($validator)->withInput();
        }

        
        $atteched_file = null;

        if ($request->hasFile('attached_files') && $project) {
            $uploadedFiles = [];
            $user_id = $request->input('seller_id');
            foreach ($request->file('attached_files') as $file) {
                $fileName = time() . '_' . $file->getClientOriginalName();
                $file->move(storage_path('app/public/uploads/project_file'), $fileName);
                $path = 'uploads/project_file/' . $fileName;
                $img = ProjectImg::create(['project_id'=>$project->id,'file_path' => $path,'user_id' => $user_id]);
                $atteched_file[] = $img->id;
            }
        }

        $validatedData = $validator->validated();

        $project->update($validatedData);
        return redirect()->back()->with('success', 'Data updated successfully!');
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
            foreach ($project->attached_files as $oldFilePath) {
                if (File::exists($oldFilePath)) {
                    File::delete($oldFilePath);
                }
            }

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
        return redirect()->back()->with('success', 'Data updated successfully!');
    }

    public function history(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'id' => 'required|integer',
        ]);
        if ($validator->fails()) {
            return response()->json(['error' => $validator->errors()], 400);
        }
        $project = Project::whereUserId($request->id)->get();
        return response()->json(['success' => true, 'data' => $project]);
    }

    public function panding()
    {
        $title = "Panding Project";
        $allprojects = Project::where('status',2)->paginate(10);
        return view('admin.projects.index',compact('allprojects','title'));
    }

    public function running ()
    {
        $title = "Running Project";
        $allprojects = Project::where('status',3)->paginate(10);
        return view('admin.projects.index',compact('allprojects','title'));
    }

    public function complete ()
    {
        $title = "completed Project";
        $allprojects = Project::where('status',4)->paginate(10);
        return view('admin.projects.index',compact('allprojects','title'));
    }

    public function payments($payment)
    {   
        $paymentDetail = PaymentDetail::whereProjectId($payment)->with('milestone')->get();
        $milestone = Milestone::whereProjectId($payment)->get();
        return view('admin.payments.project',compact('paymentDetail','milestone'));
    }

    public function remove_img($id)
    {
        $img = ProjectImg::find($id);
        if (!$img) {
            return redirect()->back()->withErrors('Image not found!')->withInput();
        }
        Storage::disk('public')->delete($img->file_path);
        $img->delete();
        return redirect()->back()->with('success', 'Image deleted successfully.');
    }

}
