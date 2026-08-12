<?php
namespace App\Http\Controllers;
use App\Support\SiteContent;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
class ServiceController extends Controller {
 public function index(): View { return view('services.index',['services'=>SiteContent::services()]); }
 public function show(string $service): View {
  $items=SiteContent::services(); if(!array_key_exists($service,$items)) throw new NotFoundHttpException('Service not found.');
  return view('services.show',['slug'=>$service,'service'=>$items[$service],'services'=>$items]);
 }
}