<?php

namespace App\Http\Controllers;

use App\Models\Instrument;
use Illuminate\Http\Request;

class InstrumentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $instrument = Instrument::all();

        return response()->json($instrument);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'model' => 'required',
            'type' => 'required',
        ]);

        $instrument = Instrument::create([
            'name' => $validated['name'],
            'model' => $validated['model'],
            'type' => $validated['type'],
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return response()->json(Instrument::find($id));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $instrument = Instrument::findOrFail($id);

        return response()->json($instrument);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $instrument = Instrument::findOrFail($id);

        $instrument->name = $request->name;
        $instrument->model = $request->model;
        $instrument->type = $request->type;

        $instrument->save();

        return response()->json($instrument);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $instrument = Instrument::findorFail($id);

        $instrument->delete();

        return response()->json('Deleted Successfully');
    }
}
