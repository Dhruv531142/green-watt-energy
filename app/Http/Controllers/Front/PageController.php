<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\InquiryRequest;
use App\Mail\InquiryMail;
use App\Models\Blog;
use App\Models\Inquiry;
use App\Models\Page;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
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
            } else {
                $view = $page->slug;
            }

            if($view == 'home'){
                $data['services'] = Service::orderBy('id','ASC')->get();
                $data['blog'] = Blog::orderBy('id','DESC')->limit(3)->get();
            }

            if($view == 'services'){
                $data['services'] = Service::orderBy('id','ASC')->get();
            }

            return view('front.' . $view, compact('data'));
        }
        else{
            abort('404');
        }
    }

    public function service_details($slug)
    {
        $service = Service::where('slug',$slug)->first();
        $data['meta_title'] = $service->meta_title;
        $data['meta_description'] = $service->meta_description;

        return view('front.service-details',compact('service','data'));
    }

    public function inquiry(InquiryRequest $request)
    {
        $request['ip'] = $request->ip();
        Inquiry::create($request->all());
        Mail::to('info@greenwattenergy.co.in')->send(new InquiryMail($request));
        return redirect()->back()->with('success','Your Inquiry sent successfully');
    }
}
