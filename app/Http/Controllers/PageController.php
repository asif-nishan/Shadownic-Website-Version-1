<?php
namespace App\Http\Controllers;
use App\Support\SiteContent;
use Illuminate\View\View;

class PageController extends Controller {
    public function home(): View {
        return view('pages.home',['services'=>SiteContent::services(),'portfolio'=>array_slice(SiteContent::portfolio(),0,3)]);
    }
    public function about(): View { return view('pages.about'); }
    public function career(): View { return view('pages.career'); }
    public function privacyPolicy(): View { return view('pages.privacy-policy'); }
    public function termsConditions(): View { return view('pages.terms-conditions'); }
}