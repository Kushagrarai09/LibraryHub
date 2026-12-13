<?php
namespace App\Http\Controllers;
use App\Models\User; use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth; use Illuminate\Support\Facades\Hash; use Illuminate\Validation\Rules\Password;
class AuthController extends Controller {
 public function showLogin(){return view('auth.login');} public function showRegister(){return view('auth.register');}
 public function login(Request $r){$data=$r->validate(['email'=>'required|email','password'=>'required|string']); if(!Auth::attempt($data,$r->boolean('remember'))) return back()->withErrors(['email'=>'These credentials do not match our records.'])->onlyInput('email'); $r->session()->regenerate(); return redirect()->intended(route('dashboard'));}
 public function register(Request $r){$data=$r->validate(['name'=>'required|string|max:120','email'=>'required|email|unique:users','password'=>['required','confirmed',Password::min(8)]]); $user=User::create([...$data,'role'=>'member']); Auth::login($user); $r->session()->regenerate(); return redirect()->route('dashboard');}
 public function logout(Request $r){Auth::logout();$r->session()->invalidate();$r->session()->regenerateToken();return redirect()->route('home');}
}
