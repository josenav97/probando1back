<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\ActiveGallary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActiveGallaryController extends Controller
{

    public function index()
    {
        $galleryImages = ActiveGallary::all();

        return view('admin.active_gallary.create',compact('galleryImages'));
    }
    public function store(Request $request)
{
    try {
        $request->validate([
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $fileName = 'active-gallery-' . uniqid() . '.' . $file->getClientOriginalExtension();
                $destinationPath = public_path('active_gallary');

                // Asegura que la carpeta existe
                if (!file_exists($destinationPath)) {
                    mkdir($destinationPath, 0755, true);
                }

                $file->move($destinationPath, $fileName);
                $relativePath = 'active_gallary/' . $fileName;

                ActiveGallary::create(['image_path' => $relativePath]);
            }
        }

        return redirect()->back()->with('success', 'Images uploaded successfully.');
    } catch (\Exception $e) {
        // Captura y muestra el error real
        return response()->json([
            'error' => 'Error al subir imagen',
            'mensaje' => $e->getMessage(),
        ], 500);
    }
}



    public function destroy(string $id)
    {

        $image = ActiveGallary::findOrFail($id);
        if (is_null($image)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Event Image not found.',
            ]);
        }
        $imagePath = public_path($image->image_path);
        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
        $image->delete();

        return redirect()->back()->with('success', 'Image removed successfully.');

    }

}
