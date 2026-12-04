<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UsersController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        $users = User::all();

        return view('features.dto.users', compact('users'));
    }

    public function create(): View
    {
        return view('features.dto.add_users');
    }

   public function store(Request $request): RedirectResponse
{
    $data = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'max:255', 'unique:users,email'],
        'password' => ['required', 'string', 'min:8'],
    ]);

    // Securely hash the password
    $data['password'] = Hash::make($data['password']);

    User::create($data);

    return redirect()
        ->route('users.index')
        ->with('success', 'User added.');
}

    public function edit($id): View
    {
        $user = User::findOrFail($id);

        return view('features.dto.add_users', compact('user'));
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $user = User::findOrFail($id);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', "unique:users,email,{$id}"],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'User updated.');
    }

    public function destroy($id): RedirectResponse
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted.');
    }
public function login(Request $request): RedirectResponse
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required', 'string'],
    ]);

    // Get Remember me checkbox
    $remember = $request->boolean('remember');

    // Authenticate the user
    if (Auth::attempt($credentials, $remember)) {

        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    // Display your animated error popup
    return back()->withErrors([
        'email' => 'Invalid email or password. Please try again.',
    ])->onlyInput('email', 'remember');
}
    //add method
}
