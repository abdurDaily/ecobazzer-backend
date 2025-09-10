<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class FrontendController extends Controller
{




    function index()
    {
        return view('frontend.index');
    }



    function about()
    {

        return view('frontend.about');
    }


    function categoryArchive(Request $request, $slug = null)
    {
        $productCategories  = Category::has('products')->where('status', 1)->withCount('products')->get();
        $products = Product::query();

        if ($slug) {
            $category = Category::where('slug', $slug)->select('id', 'category_title', 'slug')->first();
            $products->whereHas('category', function ($q) use ($slug) {
                $q->where('slug', $slug);
            });
        } else {
            $category = null;
        }
        if ($request->search) {
            $products->whereLike('title', "%$request->search%");
        }
        if ($request->category) {
            $products->where('category_id', $request->category);
        }
        if ($request->price) {
            $priceArray = str($request->price)->explode(',');
            $minPrice = $priceArray[0];
            $maxPrice = $priceArray[1];
            $products->where(function ($q) use ($minPrice) {
                $q->where('selling_price', '>=', $minPrice)->orWhere('price', '>=', $minPrice);
            })->where(function ($q) use ($maxPrice) {
                $q->where('selling_price', '<=', $maxPrice)->orWhere('price', '<=', $maxPrice);
            });
        }

        if ($request->rating) {
            $products->whereRaw('(
                SELECT AVG(rating) 
                FROM reviews 
                WHERE reviews.product_id = products.id
            ) >= ?', [$request->rating]);
        }

        if($request->sort){
            if($request->sort == 1){
                $products->latest();
            }
            if($request->sort == 2){
                $products->oldest();
            }
            if($request->sort == 3){
                $products->orderBy('selling_price','asc')->orderBy('price','asc');
            }
            if($request->sort == 4){
                $products->orderBy('selling_price','desc')->orderBy('price','desc');
            }
        }
        
        
        $products = $products->where('status', 1)->select('id', 'slug', 'title', 'price', 'selling_price', 'featured_img','stock')->paginate(15);

        return view('frontend.shop', compact('products', 'category', 'productCategories'));
        // dd($products);
    }


    function showProduct($slug)
    {
        if (!$slug) {
            abort(404);
        }
        $product = Product::with('reviews.user:id,name,email')->where('slug', $slug)->first();

        $hasReview = Review::where('user_id', auth()->user()->id ?? null)->where('product_id', $product->id)->exists();

        $relatedProducts = Product::where('status', 1)->where('category_id', $product->category_id)->whereNot('id', $product->id)->select('id', 'slug', 'title', 'price', 'selling_price', 'featured_img')->latest()->take(8)->get();

        return view('frontend.product', compact('product', 'relatedProducts', 'hasReview'));
    }


    function reviewSubmit(Request $request)
    {
        $request->validate([
            'rating' => 'required|min:0|max:5',
            'message' => 'nullable'
        ]);



        Review::create([
            'product_id' => $request->product_id,
            'user_id' => auth()->user()->id, //* Modifications
            'rating' => $request->rating,
            'message' => $request->message,
        ]);
        return back();
    }


    function search(Request $request)
    {
        $products = [];
        if ($request->search) {
            $products = Product::whereLike('title', "%$request->search%")->select('id', 'title', 'slug')->latest()->take(10)->get();
        }
        return $products;
    }
}
