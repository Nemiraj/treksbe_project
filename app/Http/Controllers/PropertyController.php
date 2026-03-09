<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;
use App\Models\NewLaunch;


class PropertyController extends Controller
{
    public function index()
{
    $properties = Property::whereIn('approved_status', [0, 1, 2])
                    ->latest()
                    ->paginate(10);

    return view('properties.index', compact('properties'));
}


    public function create()
    {
        return view('properties.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'price' => 'required',
            'type' => 'required',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $imageNames = [];

        if ($request->hasFile('images')) {

            $uploadPath = 'C:\xampp\htdocs\treaksbe\serverphp\uploads';

            foreach ($request->file('images') as $image) {
                $name = time().'_'.uniqid().'.'.$image->getClientOriginalExtension();
                $image->move($uploadPath, $name);
                $imageNames[] = $name;
            }
        }

        Property::create([
            'title'        => $request->title,
            'description'  => $request->description,
            'type'         => $request->type,
            'status'       => $request->status ?? 'sale',
            'price'        => $request->price,
            'toilets'        => $request->Tolet,
            'bedrooms'     => $request->bedrooms,
            'bathrooms'    => $request->bathrooms,
            'area_sqft'    => $request->area_sqft,
            'floor_number' => $request->floor_number,
            'address'      => $request->address,
            'city'         => $request->city ?? 'N/A',
            'availability' => $request->availability ?? 1,
            'images'       => $imageNames,
            'features'     => $request->features ?? [],

            // default pending
            'approved_status' => 0
        ]);

        return redirect('/properties')->with('success','Property Posted Successfully!');
    }

    public function show($id)
    {
        $property = Property::findOrFail($id);
        return view('properties.show', compact('property'));
    }

    // Approve / Reject
  public function updateStatus(Request $request, $id)
{
    $property = Property::findOrFail($id);

    $request->validate([
        'approved_status' => 'required|in:0,1,2'
    ]);

    $property->approved_status = $request->approved_status;
    $property->save();

    return response()->json([
        'success' => true,
        'new_status' => $property->approved_status,
        'message' =>
            $property->approved_status == 0 ? 'Property Approved' :
            ($property->approved_status == 2 ? 'Property Rejected' : 'Pending')
    ]);
}

// SHOW EDIT FORM
public function edit($id)
{
    $property = Property::findOrFail($id);
    return view('properties.edit', compact('property'));
}


// UPDATE PROPERTY
public function update(Request $request, $id)
{
    $property = Property::findOrFail($id);

    $request->validate([
        'title' => 'required|max:255',
        'price' => 'required',
        'type' => 'required',
        'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
    ]);

    $imageNames = $property->images ?? [];

    // upload new images (optional)
    if ($request->hasFile('images')) {

        $uploadPath = 'C:\xampp\htdocs\treaksbe\serverphp\uploads';

        foreach ($request->file('images') as $image) {
            $name = time().'_'.uniqid().'.'.$image->getClientOriginalExtension();
            $image->move($uploadPath, $name);
            $imageNames[] = $name;
        }
    }

    $property->update([
        'title'        => $request->title,
        'description'  => $request->description,
        'type'         => $request->type,
        'status'       => $request->status ?? 'sale',
        'price'        => $request->price,
        'bedrooms'     => $request->bedrooms,
        'bathrooms'    => $request->bathrooms,
        'area_sqft'    => $request->area_sqft,
        'floor_number' => $request->floor_number,
        'address'      => $request->address,
        'city'         => $request->city ?? 'N/A',
        'availability' => $request->availability ?? 1,
        'images'       => $imageNames,
        'features'     => $request->features ?? [],
    ]);

    return redirect('/properties')->with('success','Property Updated Successfully!');
}
 public function createNewLaunch()
{
    return view('property.newlaunch');
}
public function storeNewLaunch(Request $request)
{
    $imageUrl = $request->image_url;

    NewLaunch::create([
        'title'         => $request->title,
        'city'          => $request->city,
        'location'      => $request->location,
        'price'         => $request->price,
        'configuration' => $request->configuration,
        'builder'       => $request->builder,
        'url'           => $request->url,
        'status'        => $request->status,
        'images'        => $imageUrl
    ]);

    return redirect('/properties')->with('success','New Launch Project Published Successfully!');
}

public function listNewLaunch()
{
    return view('property.newlaunchlist');
}
public function createcommerical()
    {
        return view('properties.createcommerical');
    }

}
