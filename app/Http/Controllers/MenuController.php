<?php

namespace App\Http\Controllers;

use App\Models\MenuCategory;
use Illuminate\View\View;

class MenuController extends Controller
{
    public function index(): View
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Get Active Menu Items from Database
        |--------------------------------------------------------------------------
        */

        $categories = MenuCategory::query()
            ->with(['items' => function ($query) {

                $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id');

            }])
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->filter(function ($category) {

                return $category->items->isNotEmpty();

            });


        /*
        |--------------------------------------------------------------------------
        | 2. Prepare Categories for Frontend Filter
        |--------------------------------------------------------------------------
        */

        $menuCategories = $categories->map(function ($category) {

            return [
                'id' => $category->slug,
                'name' => $category->name,
                'items' => $category->items->all(),
            ];

        })->values()->all();


        /*
        |--------------------------------------------------------------------------
        | 3. Prepare Menu Cards
        |--------------------------------------------------------------------------
        */

        $menuItems = $categories->flatMap(function ($category) {

            return $category->items->map(function ($item) use ($category) {

                $path = $item->image_path;

                return [
                    'name' => $item->name,
                    'en' => $item->english_name,
                    'price' => $item->price,
                    'description' => $item->description,

                    'category_id' => $category->slug,
                    'category_name' => $category->name,

                    'image' => $path,

                    'has_image' => $path !== null
                        && is_file(public_path($path)),

                    'featured' => $item->is_featured,
                ];

            });

        })->values()->all();


        /*
        |--------------------------------------------------------------------------
        | 4. Return Frontend Menu Page
        |--------------------------------------------------------------------------
        */

        return view('front.menu', [
            'menuCategories' => $menuCategories,
            'menuItems' => $menuItems,
            'pageTitle' => 'အစားအသောက်များ',
        ]);
    }
}
