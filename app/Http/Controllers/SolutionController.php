<?php
namespace App\Http\Controllers;
use App\Support\SiteContent;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
class SolutionController extends Controller {
 public function index(): View { return view('solutions.index',['solutions'=>SiteContent::solutions()]); }
 public function show(string $solution): View {
  $items=SiteContent::solutions(); if(!array_key_exists($solution,$items)) throw new NotFoundHttpException('Solution not found.');
  return view('solutions.show',['slug'=>$solution,'solution'=>$items[$solution],'solutions'=>$items]);
 }
}