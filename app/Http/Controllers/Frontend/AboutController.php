<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\{CompanyInfo, Team, Certificate};
use Illuminate\Http\Request;

class AboutController extends Controller
{
    public function index()
    {
        $data = [
            'companyInfo' => CompanyInfo::first(),
            'teams' => Team::active()->ordered()->get(),
            'certificates' => Certificate::active()->ordered()->get(),
        ];

        return view('frontend.about', $data);
    }
}
