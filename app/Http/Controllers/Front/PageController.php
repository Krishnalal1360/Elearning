<?php

namespace App\Http\Controllers\Front;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PageController extends Controller
{    
    /**
     * PageController list method.
     *
     */
    public function privacyIndex()
    {
        return view('front.pages.privacy.index');
    }
    public function TermsIndex()
    {
        return view('front.pages.terms.index');
    }
}