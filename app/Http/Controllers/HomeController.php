<?php

namespace App\Http\Controllers;

use App\Models\Home;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function home()
    {
        $home = Home::all();
        return view('home', compact('home'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'age'         => 'required|numeric',
            'fatherName'  => 'required|string',
            'motherName'  => 'nullable|string',
            'citizenshipNO' => 'nullable|string',
            'salary'      => 'nullable|numeric',
        ]);

        Home::create($request->all());


        return redirect()->route('home')
                         ->with('success', 'Student added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Home $home)
    {
        return view('show', compact('home'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Home $home)
    {
        return view('edit', compact('home'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Home $home)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'age'           => 'required|numeric',
            'fatherName'    => 'required|string',
            'motherName'    => 'nullable|string',
            'citizenshipNO' => 'nullable|string',
            'salary'        => 'nullable|numeric',
        ]);

        $home->update($request->all());


        return redirect()->route('home')
                         ->with('success', 'Student updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Home $home)
    {
        $home->delete();
        return redirect()->route('home')
                         ->with('success', 'Student deleted successfully!');
    }
}
