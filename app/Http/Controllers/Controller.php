<?php


namespace App\Http\Controllers;

use App\Models\AwardList;
use App\Models\Blog;
use App\Models\Category;
use App\Models\ChildCategory;
use App\Models\Contact;
use App\Models\Newslatter;
use App\Models\OfficeAddress;
use App\Models\Platform;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Project;
use App\Models\Service;
use App\Models\ServiceePage;
use App\Models\Slider;
use App\Models\SubCategory;
use App\Models\WorkflowCategory;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;


class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;


    public function home()
    {


        return view('frontend.home.index');
    }

    public function about()
    {


        return view('frontend.about.index');
    }

    public function services()
    {

        $serviceContent = ServiceePage::first();

        $categories = WorkflowCategory::with('categoryWorkflowServices')->get();

        $services = Service::get();

        $awrds = AwardList::get();


        return view('frontend.service.index', compact('serviceContent', 'categories', 'services', 'awrds'));
    }

    public function contact()
    {
        $contact = Platform::first();
        $addresses = OfficeAddress::get();

        return view('frontend.contact.index', compact('contact', 'addresses'));
    }

    public function contactStore(Request $request)
    {
        try {
            Contact::create($request->all());
            return back()->with('success', 'Successfully send Your Message');

        } catch (\Exception $exception) {
            // return $exception->getMessage();
            return back()->with('failed', $exception->getMessage());
        }

    }

    public function products(Request $request)
    {

        $categories = ProductCategory::with('categorySubCategories', 'categorySubCategories.subCategoryChildCategories')->get();
        $category_id = $category_id = $child_category_id = NULL;
        $query = Product::with('category', 'sub_category', 'child_category');
        $slides = NULL;
        $productSlider = NULL;
        if ($request->category_id) {
            $query = $query->where('category_id', $request->category_id);
            $slides = ProductCategory::with('media')->find($request->category_id);
        }
        if ($request->sub_category_id) {
            $query = $query->where('sub_category_id', $request->sub_category_id);
            $slides = SubCategory::with('media')->find($request->sub_category_id);
        }
        if ($request->child_category_id) {
            $query = $query->where('child_category_id', $request->child_category_id);
            $slides = ChildCategory::with('media')->find($request->child_category_id);
        }
        $products = $query->paginate(9);

        if(!$request->query()){
            $productSlider = Slider::where('category','product')->get();
        }

        return view('frontend.product.index', compact('categories', 'products', 'slides', 'productSlider'));
    }

    public function productDetails($id)
    {

        $product = Product::with('category', 'sub_category', 'child_category')->find($id);

        $related_products = Product::with('category', 'sub_category', 'child_category')
            ->where('category_id', $product->category_id)->limit(9)->get();


        return view('frontend.product.details', compact('related_products', 'product'));
    }




    public function projects(Request $request)
    {

        $categories = Category::get();

        $query = Project::with('category');
        if ($request->category_id) {
            $query = $query->where('category_id', $request->category_id);
        }

        $projects = $query->get();


        return view('frontend.project.index', compact('categories', 'projects'));
    }

    public function newsletter(Request $request)
    {


        $categories = ProductCategory::with('categorySubCategories', 'categorySubCategories.subCategoryChildCategories')->get();

        $blogs = Newslatter::paginate(5);


        return view('frontend.newsletter.index', compact('blogs', 'categories'));
    }

    public function blogs(Request $request)
    {


        $query = Blog::OrderBy('created_at', "DESC");
        if ($request->category) {
            $query = $query->where('category', $request->category);
        }

        $blogs = $query->get();


        return view('frontend.blog.index', compact('blogs'));
    }
    public function blogDetails($id)
    {

        $blog = Blog::find($id);
        if (!$blog){
            return redirect()->route('blogs');
        }


        $related_blogs = Blog::where('category', $blog->category)->get();


        return view('frontend.blog.details', compact('related_blogs', 'blog'));
    }

    public function getSubCategories($category_id)
    {
        $subCategories = SubCategory::where('category_id', $category_id)
            ->select('id', 'title')
            ->get()
            ->toArray(); // Convert to array
        return response()->json($subCategories);
    }

    public function getChildCategories($sub_category_id)
    {
        $childCategories = ChildCategory::where('sub_category_id', $sub_category_id)
            ->select('id', 'title')
            ->get()
            ->toArray(); // Convert to array
        return response()->json($childCategories);
    }
}
