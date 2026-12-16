<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Page;
use App\Models\StudyProgram;
use App\Models\Facility;
use App\Models\HeroSlide;
use App\Models\Testimonial;
use App\Models\SiteLink;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }
}
