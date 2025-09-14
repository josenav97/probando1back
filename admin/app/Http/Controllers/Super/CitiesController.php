<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\City;
use Illuminate\Http\Request;

class CitiesController extends Controller
{
    /**
     * Display a listing of the cities.
     */
    public function index()
    {
        $cities = City::orderBy('id', 'desc')->paginate(10);
        return view('admin.cities.index', compact('cities'));
    }

    /**
     * Show the form for creating a new city.
     */
    public function create()
    {
        return view('admin.cities.create');
    }

    /**
     * Store a newly created city in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:cities,city',
        ]);

        City::create([
            'city' => $request->name,
        ]);

        return redirect()->route('super.admin.cities.index')->with('success', 'City added successfully.');
    }

    /**
     * Display the specified city.
     */
    public function show($id)
    {
        $city = City::findOrFail($id);
        return view('admin.cities.show', compact('city'));
    }

    /**
     * Show the form for editing the specified city.
     */
    public function edit($id)
    {
        $city = City::findOrFail($id);
        return view('admin.cities.create', compact('city'));
    }

    /**
     * Update the specified city in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:cities,city,' . $id,
        ]);

        $city = City::findOrFail($id);
        $city->update([
            'city' => $request->name,
        ]);

        return redirect()->route('super.admin.cities.index')->with('success', 'City updated successfully.');
    }

    /**
     * Remove the specified city from storage.
     */
    public function destroy($id)
    {
        $city = City::findOrFail($id);
        $city->delete();

        return redirect()->route('super.admin.cities.index')->with('success', 'City deleted successfully.');
    }

    public function search(Request $request)
    {
        $request->validate([
            'name' => 'nullable|string|max:255',
        ]);

        $query = City::query();

        if ($request->filled('name')) {
            $query->where('city', 'LIKE', '%' . $request->name . '%');
        }

        $cities = $query->paginate(10);
        return view('admin.cities.index', compact('cities'));
    }
}
