<?php
namespace App\Http\Controllers;
use App\Support\SiteContent;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
class BlogController extends Controller {
 public function index(): View { return view('blog.index',['posts'=>SiteContent::blogPosts()]); }
 public function show(string $post): View {
  $items=SiteContent::blogPosts(); if(!array_key_exists($post,$items)) throw new NotFoundHttpException('Article not found.');
  return view('blog.show',['slug'=>$post,'post'=>$items[$post]]);
 }
}