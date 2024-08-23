<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Page;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(Request $request)
    {
        $urlSegment = $request->segment(1);
        if(empty($urlSegment)){
            $slug = '/';
        }
        else{
            $slug = $urlSegment;
        }
        $page = Page::where('slug',"=",$slug)->first();
        if(isset($page) && !empty($page)){
            $data['meta_title'] = $page->meta_title;
            $data['meta_description'] = $page->meta_description;
            $data['page_details'] = $page;

            $view = 'default';
            if(empty($slug) || $slug == "/"){
                $view = 'home';
            }

            if($view == 'home'){
                $data['services'] = Service::orderBy('id','ASC')->get();
                $data['blog'] = Blog::orderBy('id','DESC')->limit(3)->get();
            }
            return view('front.' . $view, compact('data'));
        }
        else{
            abort('404');
        }
    }
}
