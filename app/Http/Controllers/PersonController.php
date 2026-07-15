<?php

namespace App\Http\Controllers;

use App\Models\Person;
use Illuminate\Http\Client\Request as ClientRequest;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    public function home()
    {
        $persons = Person::latest()->paginate(10);
        return view('home', compact('persons'));
    }

    public function form()
    {
        return view('form');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'dob' => 'nullable|date',
            'age' => 'nullable|integer|min:0|max:120',
            'gender' => 'nullable|string',
            'marital_status' => 'nullable|string',
            'mobile' => 'required|string|max:20',
            'email' => 'required|email|unique:persons,email',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'district' => 'nullable|string',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'pincode' => 'nullable|string',
            'qualification' => 'nullable|string',
            'college_name' => 'nullable|string',
            'year_of_passing' => 'nullable|digits:4',
            'percentage' => 'nullable|string',
            'languages' => 'nullable|string',
            'interests' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('photos', 'public');
        }

        Person::create($validated);

        return redirect()->route('home')->with('success', 'Person added successfully!');
    }

    public function show(Person $person)
    {
        return view('view_details', compact('person'));
    }

    public function edit(Person $person)
    {
        return view('edit_form', compact('person'));
    }

    public function destroy(Person $person)
    {
        $person->delete();
        return redirect()->route('home')->with('success', 'Person deleted successfully!');
    }

    public function update(Request $request, Person $person)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'dob' => 'nullable|date',
            'age' => 'nullable|integer|min:0|max:120',
            'gender' => 'nullable|string',
            'marital_status' => 'nullable|string',
            'mobile' => 'required|string|max:20',
            'email' => 'required|email|unique:persons,email',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'district' => 'nullable|string',
            'state' => 'nullable|string',
            'country' => 'nullable|string',
            'pincode' => 'nullable|string',
            'qualification' => 'nullable|string',
            'college_name' => 'nullable|string',
            'year_of_passing' => 'nullable|digits:4',
            'percentage' => 'nullable|string',
            'languages' => 'nullable|string',
            'interests' => 'nullable|string',
            'photo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $person->update($validated);

        return redirect()->route('home')->with('success', 'Person updated successfully!');
    }
}
