<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Http\Requests\InquiryRequest;
use App\Mail\InquiryMail;
use App\Models\Blog;
use App\Models\Inquiry;
use App\Models\Page;
use App\Models\Project;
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

            $data['services'] = Service::orderBy('id','ASC')->get();

            if($view == 'home'){
                $data['blog'] = Blog::orderBy('id','DESC')->limit(3)->get();
            }

            if($view == 'projects'){
                $data['projects'] = Project::orderBy('id','DESC')->paginate(2);
            }

            if($view == 'blog'){
                $data['blogs'] = Blog::orderBy('id','DESC')->paginate(2);
                $data['latest_blogs'] = Blog::orderBy('id','DESC')->limit(10)->get();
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
        $other_services = Service::orderBy('id','ASC')->where('slug','!=',$slug)->get();
        $data['services'] = Service::orderBy('id','ASC')->get();
        $data['meta_title'] = $service->meta_title;
        $data['meta_description'] = $service->meta_description;

        return view('front.service-details',compact('service','other_services','data'));
    }

    public function project_details($slug)
    {
        $project = Project::where('slug',$slug)->first();
        $data['services'] = Service::orderBy('id','ASC')->get();
        $data['meta_title'] = $project->meta_title;
        $data['meta_description'] = $project->meta_description;

        return view('front.project-details',compact('project','data'));
    }

    public function blog_details($slug)
    {
        $blog = Blog::where('slug',$slug)->first();
        $latest_blogs = Blog::orderBy('id','DESC')->limit(10)->get();
        $data['services'] = Service::orderBy('id','ASC')->get();
        $data['meta_title'] = $blog->meta_title;
        $data['meta_description'] = $blog->meta_description;

        return view('front.blog-details',compact('blog','latest_blogs','data'));
    }

    public function inquiry(InquiryRequest $request)
    {
        $request['ip'] = $request->ip();
        Inquiry::create($request->all());
        Mail::to('info@greenwattenergy.co.in')->send(new InquiryMail($request));
        return redirect()->back()->with('success',trans('global.contact_form_message'));
    }


}
