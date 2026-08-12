<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
class AuthController extends Controller {
 public function showLogin(): View { return view('auth.login'); }
 public function login(Request $request): RedirectResponse {
  $credentials=$request->validate(['email'=>'required|email','password'=>'required|string']);
  if(!Auth::attempt($credentials,$request->boolean('remember'))) return back()->withErrors(['email'=>'Invalid administrator credentials.'])->withInput($request->only('email'));
  if(!Auth::user()->is_admin){ Auth::logout(); return back()->withErrors(['email'=>'This account does not have administrator access.']); }
  $request->session()->regenerate(); return redirect()->intended(route('admin.dashboard'));
 }
 public function logout(Request $request): RedirectResponse { Auth::logout(); $request->session()->invalidate(); $request->session()->regenerateToken(); return redirect()->route('admin.login'); }
}