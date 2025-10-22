<?php

namespace App\Http\Controllers;

use App\Models\Tobestic;
use App\Models\Dojo;
use Illuminate\Http\Request;

class TobesticController extends Controller
{
    public function about()
    {
        
        return view('tobestic.about');
    }

    public function staff()
    {

         // route --> /ninjas/
        //fetch all records & pass into the index view
        //  $staff = Tobestic::all();
        // Paginate records
        // Eager load dojo relationship
        // Order by creation date descending
        $staff = Tobestic::with('dojo')->orderBy('created_at', 'desc')->paginate(9);

       return view('tobestic.staff', ['staff' => $staff]);
    }

    public function show($id)
    {
         // show single ninja record
         // Eager load dojo relationship
        $member = Tobestic::with('dojo')->findOrFail($id);
        return view('tobestic.show', ['member' => $member]);
    }

    public function create()
    {
        $dojos = Dojo::all();
        return view('tobestic.create', compact('dojos'));
    }

    // Store new Tobestic member
    public function store(Request $request)
    {
        // Validate input data
       $validate = $request->validate([
            'name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'bio' => 'required|string|min:200|max:1000',
            'skill_level' => 'required|string|in:Beginner,Intermediate,Advanced,Expert',
            'dojo_id' => 'required|exists:dojos,id',
        ]);

        Tobestic::create($validate);

        return redirect()->route('staff')->with('success', 'Tobestic member created successfully!');
    }

    // Delete Tobestic member
    public function destroy($id)
    {
        $member = Tobestic::findOrFail($id);
        $member->delete();

        return redirect()->route('staff')->with('success', 'Tobestic member deleted successfully!');
    }
}

