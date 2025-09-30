<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;
use App\Http\Requests\ContactRequest;
use Illuminate\Support\Facades\Auth;

class TimesheetController extends Controller
{
    public function index()
{
  return view('attendance');
}


  public function login(ContactRequest $request)
  {
    return view('login');
  }
  
  public function attendance()
    {
        return view('attendance.attendance');
    }
    
}


