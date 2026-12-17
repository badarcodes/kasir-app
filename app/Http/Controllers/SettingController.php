<?php

namespace App\Http\Controllers;

use App\Models\StoreSetting;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $setting = StoreSetting::current();

        return view('settings.index', compact('setting'));
    }
}
