<?php
namespace App\Http\Controllers;
use App\Support\SiteContent;
use Illuminate\View\View;
class PortfolioController extends Controller { public function index(): View { return view('portfolio.index',['projects'=>SiteContent::portfolio()]); } }