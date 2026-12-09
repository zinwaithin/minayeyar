<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MenuItemController extends Controller
{
    // ========================================
    // 1. MENU LIST
    // ========================================

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $query = MenuItem::query()->with('category');

        if ($search !== '') {
            $query->where(function ($builder) use ($search) {
                $builder->where(
                    'name',
                    'like',
                    '%' . $search . '%'
                )->orWhere(
                    'english_name',
                    'like',
                    '%' . $search . '%'
                );
            });
        }

        $items = $query
            ->orderBy('menu_category_id')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view(
            'admin.menu-items.index',
            compact('items', 'search')
        );
    }

    // ========================================
    // 2. SHOW CREATE FORM
    // ========================================

    public function create(): View
    {
        $categories = MenuCategory::query()
            ->orderBy('sort_order')
            ->get();

        return view(
            'admin.menu-items.form',
            compact('categories')
        );
    }

    // ========================================
    // 3. SAVE NEW MENU ITEM
    // ========================================

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        $baseSlug = Str::slug($data['english_name'])
            ?: Str::lower(Str::random(10));

        $slug = $baseSlug;
        $suffix = 2;

        while (MenuItem::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $suffix++;
        }

        $data['slug'] = $slug;
        $data['image_path'] = $this->uploadImage($request);

        MenuItem::create($data);

        return redirect()
            ->route('admin.menu-items.index')
            ->with(
                'success',
                'ဟင်းလျာအသစ် ထည့်ပြီးပါပြီ။'
            );
    }

    // ========================================
    // 4. SHOW EDIT FORM
    // ========================================

    public function edit(MenuItem $menuItem): View
    {
        $categories = MenuCategory::query()
            ->orderBy('sort_order')
            ->get();

        return view(
            'admin.menu-items.form',
            compact('menuItem', 'categories')
        );
    }

    // ========================================
    // 5. UPDATE MENU ITEM
    // ========================================

    public function update(
        Request $request,
        MenuItem $menuItem
    ): RedirectResponse {

        $data = $this->validatedData($request);

        $previousImage = $menuItem->image_path;
        $newImage = $this->uploadImage($request);

        if ($newImage !== null) {

            $data['image_path'] = $newImage;

        } elseif ($request->boolean('remove_image')) {

            $data['image_path'] = null;

        }

        $menuItem->update($data);

        if (
            ($newImage !== null ||
                $request->boolean('remove_image'))
            &&
            $previousImage !== $menuItem->image_path
        ) {
            $this->deleteUploadedImage($previousImage);
        }

        return redirect()
            ->route('admin.menu-items.index')
            ->with(
                'success',
                'ဟင်းလျာအချက်အလက် ပြင်ဆင်ပြီးပါပြီ။'
            );
    }

    // ========================================
    // 6. DELETE MENU ITEM
    // ========================================

    public function destroy(
        MenuItem $menuItem
    ): RedirectResponse {

        $image = $menuItem->image_path;

        $menuItem->delete();

        $this->deleteUploadedImage($image);

        return redirect()
            ->route('admin.menu-items.index')
            ->with(
                'success',
                'ဟင်းလျာကို Database မှ ဖျက်ပြီးပါပြီ။'
            );
    }

    // ========================================
    // 7. VALIDATE FORM DATA
    // ========================================

    private function validatedData(Request $request): array
    {
        $data = $request->validate([

            'menu_category_id' => [
                'required',
                'integer',
                'exists:menu_categories,id',
            ],

            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'english_name' => [
                'required',
                'string',
                'max:150',
            ],

            'description' => [
                'nullable',
                'string',
                'max:2000',
            ],

            'price' => [
                'required',
                'integer',
                'min:0',
                'max:100000000',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
                'max:65535',
            ],

            'is_featured' => [
                'required',
                'boolean',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

            'remove_image' => [
                'sometimes',
                'boolean',
            ],

            'image' => [
                'nullable',
                'image',
                'mimes:webp',
                'max:2048',
            ],

        ]);

        unset($data['image'], $data['remove_image']);

        return $data;
    }

    // ========================================
    // 8. UPLOAD WEBP IMAGE
    // ========================================

    private function uploadImage(Request $request): ?string
    {
        if (!$request->hasFile('image')) {
            return null;
        }

        $path = $request->file('image')
            ->store('menu', 'public');

        if ($path === false) {
            throw new \RuntimeException(
                'WebP image upload failed.'
            );
        }

        return 'storage/' . $path;
    }

    // ========================================
    // 9. DELETE MANAGED UPLOADED IMAGE
    // ========================================

    private function deleteUploadedImage(?string $path): void
    {
        /*
         * Original images under:
         * public/assets/images/menu/
         * will not be deleted.
         */

        if (
            $path !== null &&
            Str::startsWith($path, 'storage/menu/')
        ) {

            Storage::disk('public')->delete(
                Str::after($path, 'storage/')
            );

        }
    }
}
