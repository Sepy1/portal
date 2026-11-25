<?php
namespace App\Http\Middleware;
use Closure;use Illuminate\Http\Request;use Symfony\Component\HttpFoundation\Response;
class EnsureAdminAuthenticated{public function handle(Request $request,Closure $next):Response{return $request->session()->get('admin_authenticated')===true?$next($request):redirect()->route('admin.login');}}
