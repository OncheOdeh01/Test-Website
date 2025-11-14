<?php

namespace App\Http\Controllers;

use App\Models\UserForm;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class UserFormController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $userForms = \App\Models\UserForm::latest()->get();
    return view('user_forms.index', compact('userForms'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('user_forms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:user_forms,email',
        'message' => 'nullable|string',
        'password' => 'required|min:6|confirmed',
        'image' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $validated['image'] = $request->file('image')->store('user_forms', 'public');
    }

    $validated['password'] = \Hash::make($validated['password']);

    \App\Models\UserForm::create($validated);

    return redirect()->route('user_forms.index')->with('success', 'User created successfully!');
}

/**
 * Display the specified resource.
 */
public function show(UserForm $userForm)
{
    return view('user_forms.show', compact('userForm'));
}

    /**
     * Show the form for editing the specified resource.
     */
    
    public function update(Request $request, UserForm $userForm)
{
    $validated = $request->validate([
        'name' => 'required',
        'email' => 'required|email|unique:user_forms,email,' . $userForm->id,
        'password' => 'nullable|min:6|confirmed',
        'image' => 'nullable|image|max:2048',
    ]);

    if ($request->hasFile('image')) {
        // Delete old image if exists
        if ($userForm->image) {
            Storage::disk('public')->delete($userForm->image);
        }
        $validated['image'] = $request->file('image')->store('user_forms', 'public');
    }

    // Hash password if provided
    if (!empty($validated['password'])) {
        $validated['password'] = Hash::make($validated['password']);
    } else {
        unset($validated['password']);
    }

    $userForm->update($validated);

    return redirect()->route('user_forms.index')->with('success', 'User updated successfully!');
}

/**
 * Show the form for editing the specified resource.
 */
public function edit(UserForm $userForm)
{
    return view('user_forms.edit', compact('userForm'));
}

/**
 * Remove the specified resource from storage.
 */
public function destroy(UserForm $userForm)
    {
        $userForm->delete();
        return redirect()->route('user_forms.index')->with('success', 'User form deleted successfully.');
    }
}
