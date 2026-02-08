<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function showForm()
    {
        return view('form');
    }

    public function submitForm(Request $request)
    {
        // basic validation
        $validated = $request->validate([
            'name' => 'required|alpha|max:15',
            'surname' => 'required|alpha|max:25',
            'email' => 'nullable|email',
        ], [
            'name.required' => 'The name field is required.',
            'name.alpha' => 'The name must contain only letters.',
            'name.max' => 'The name cannot be longer than 15 characters.',
            'surname.required' => 'The surname field is required.',
            'surname.alpha' => 'The surname must contain only letters.',
            'surname.max' => 'The surname cannot be longer than 25 characters.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        // save to session
        Session::put('user_data', [
            'name' => $validated['name'],
            'surname' => $validated['surname'],
            'email' => $validated['email'] ?? null,
        ]);

        return redirect()->route('info');
    }

    public function showInfo()
    {
        if (!Session::has('user_data')) {
            return redirect()->route('form');
        }

        return view('info');
    }

    public function clearSession()
    {
        Session::forget('user_data');
        return redirect()->route('home');
    }
}
