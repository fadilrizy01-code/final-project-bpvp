<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Zone;

class ZoneController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $zones = \App\Models\Zone::all();
        return view('admin.pages.zones.index', compact('zones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.pages.zones.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
      $validated = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'price_range' => 'required',
            'image'=> 'nullable|image|max:2048|mimes:jpg,jpeg,png',
        ]);

        if ($request->hasFile('image')){
                $imagePath = $request->file('image')->store('images','public');
                $validated['image'] = basename($imagePath);
            }
            Zone::create($validated);

            return redirect('/admin/zones')->with('success','Zone created successfully.');  
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $zone = Zone::find($id);
        return view('admin.pages.zones.show', compact('zone'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $zone = Zone::find($id);
        return view('admin.pages.zones.edit', compact('zone'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $zone = Zone::find($id);
        if (!$zone) {
            return redirect('/admin/zones')->with('error', 'Zone not found.');
        }

        $validated = $request->validate([
            'name' => 'required',
            'description' => 'nullable',
            'price_range' => 'required',
            'image'=> 'nullable|image|max:2048|mimes:jpg,jpeg,png',
        ]);

        if ($request->hasFile('image')){
                $imagePath = $request->file('image')->store('images','public');
                $validated['image'] = basename($imagePath);
            }

        $zone->update($validated);

        return redirect('/admin/zones')->with('success', 'Zone updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $zone = Zone::find($id);
        if (!$zone) {
            return redirect('/admin/zones')->with('error', 'Zone not found.');
        }

        $zone->delete();

        return redirect('/admin/zones')->with('success', 'Zone deleted successfully.');
    }

    public function showZone(Zone $zone)
    {
        return view('landing.pages.detail-zone', compact('zone'));
    }
}
