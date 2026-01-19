<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class PageController extends Controller
{
    /**
     * Display a listing of pages
     */
    public function index(Request $request): View
    {
        $query = Page::query();

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        // Search by title or slug
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', '%' . $search . '%')
                  ->orWhere('slug', 'like', '%' . $search . '%');
            });
        }

        // Sort by specified column
        $sortBy = $request->get('sort_by', 'sort_order');
        $sortOrder = $request->get('sort_order', 'asc');
        
        if (in_array($sortBy, ['title', 'slug', 'is_active', 'sort_order', 'created_at'])) {
            $query->orderBy($sortBy, $sortOrder);
        } else {
            $query->orderBy('sort_order')->orderBy('title');
        }

        $pages = $query->paginate(15)->withQueryString();

        return view('admin.pages.index', compact('pages'));
    }

    /**
     * Show the form for creating a new page
     */
    public function create(): View
    {
        return view('admin.pages.create');
    }

    /**
     * Store a newly created page
     */
    public function store(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:200',
            'slug' => 'nullable|string|max:200|unique:pages,slug|regex:/^[a-z0-9-]+$/',
            'content' => 'required|string',
            'meta_description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'boolean',
        ], [
            'title.required' => 'عنوان الصفحة مطلوب',
            'title.max' => 'عنوان الصفحة لا يمكن أن يتجاوز 200 حرف',
            'slug.unique' => 'الرابط المختصر موجود مسبقاً',
            'slug.regex' => 'الرابط المختصر يجب أن يحتوي على أحرف إنجليزية صغيرة وأرقام وشرطات فقط',
            'content.required' => 'محتوى الصفحة مطلوب',
            'meta_description.max' => 'وصف الصفحة لا يمكن أن يتجاوز 500 حرف',
            'sort_order.integer' => 'ترتيب الصفحة يجب أن يكون رقماً صحيحاً',
            'sort_order.min' => 'ترتيب الصفحة يجب أن يكون 0 أو أكثر',
            'sort_order.max' => 'ترتيب الصفحة لا يمكن أن يتجاوز 9999',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        
        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        } else {
            $data['slug'] = Str::slug($data['slug']);
        }
        
        // Ensure slug is unique
        $originalSlug = $data['slug'];
        $counter = 1;
        while (Page::where('slug', $data['slug'])->exists()) {
            $data['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        // Set default values
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->has('is_active');

        Page::create($data);

        return redirect()->route('admin.pages.index')
            ->with('success', 'تم إنشاء الصفحة بنجاح');
    }

    /**
     * Display the specified page
     */
    public function show(Page $page): View
    {
        return view('admin.pages.show', compact('page'));
    }

    /**
     * Show the form for editing the specified page
     */
    public function edit(Page $page): View
    {
        return view('admin.pages.edit', compact('page'));
    }

    /**
     * Update the specified page
     */
    public function update(Request $request, Page $page): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:200',
            'slug' => [
                'nullable',
                'string',
                'max:200',
                'regex:/^[a-z0-9-]+$/',
                Rule::unique('pages', 'slug')->ignore($page->id)
            ],
            'content' => 'required|string',
            'meta_description' => 'nullable|string|max:500',
            'sort_order' => 'nullable|integer|min:0|max:9999',
            'is_active' => 'boolean',
        ], [
            'title.required' => 'عنوان الصفحة مطلوب',
            'title.max' => 'عنوان الصفحة لا يمكن أن يتجاوز 200 حرف',
            'slug.unique' => 'الرابط المختصر موجود مسبقاً',
            'slug.regex' => 'الرابط المختصر يجب أن يحتوي على أحرف إنجليزية صغيرة وأرقام وشرطات فقط',
            'content.required' => 'محتوى الصفحة مطلوب',
            'meta_description.max' => 'وصف الصفحة لا يمكن أن يتجاوز 500 حرف',
            'sort_order.integer' => 'ترتيب الصفحة يجب أن يكون رقماً صحيحاً',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $data = $validator->validated();
        
        // Generate slug if not provided
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        } else {
            $data['slug'] = Str::slug($data['slug']);
        }
        
        // Ensure slug is unique (excluding current page)
        $originalSlug = $data['slug'];
        $counter = 1;
        while (Page::where('slug', $data['slug'])->where('id', '!=', $page->id)->exists()) {
            $data['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }
        
        // Set default values
        $data['sort_order'] = $data['sort_order'] ?? 0;
        $data['is_active'] = $request->has('is_active');

        $page->update($data);

        return redirect()->route('admin.pages.index')
            ->with('success', 'تم تحديث الصفحة بنجاح');
    }

    /**
     * Remove the specified page
     */
    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();

        return redirect()->route('admin.pages.index')
            ->with('success', 'تم حذف الصفحة بنجاح');
    }

    /**
     * Toggle the active status of a page
     */
    public function toggleStatus(Page $page): RedirectResponse
    {
        $page->update([
            'is_active' => !$page->is_active
        ]);

        $status = $page->is_active ? 'تفعيل' : 'إلغاء تفعيل';
        
        return redirect()->back()
            ->with('success', "تم {$status} الصفحة بنجاح");
    }

    /**
     * Bulk update pages status
     */
    public function bulkUpdateStatus(Request $request): RedirectResponse
    {
        $request->validate([
            'page_ids' => 'required|array',
            'page_ids.*' => 'exists:pages,id',
            'status' => 'required|boolean'
        ]);

        $count = Page::whereIn('id', $request->page_ids)
            ->update(['is_active' => $request->status]);

        $statusText = $request->status ? 'تفعيل' : 'إلغاء تفعيل';
        
        return redirect()->back()
            ->with('success', "تم {$statusText} {$count} صفحة بنجاح");
    }

    /**
     * Update sort order for pages
     */
    public function updateSortOrder(Request $request): RedirectResponse
    {
        $request->validate([
            'pages' => 'required|array',
            'pages.*.id' => 'required|exists:pages,id',
            'pages.*.sort_order' => 'required|integer|min:0'
        ]);

        foreach ($request->pages as $pageData) {
            Page::where('id', $pageData['id'])
                ->update(['sort_order' => $pageData['sort_order']]);
        }

        return redirect()->back()
            ->with('success', 'تم تحديث ترتيب الصفحات بنجاح');
    }

    /**
     * Generate a unique slug from title
     */
    public function generateSlug(Request $request): \Illuminate\Http\JsonResponse
    {
        $request->validate([
            'title' => 'required|string|max:200',
            'current_id' => 'nullable|integer|exists:pages,id'
        ]);

        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $counter = 1;

        // Check for uniqueness
        $query = Page::where('slug', $slug);
        if ($request->current_id) {
            $query->where('id', '!=', $request->current_id);
        }

        while ($query->exists()) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
            $query = Page::where('slug', $slug);
            if ($request->current_id) {
                $query->where('id', '!=', $request->current_id);
            }
        }

        return response()->json(['slug' => $slug]);
    }

    /**
     * Preview page content
     */
    public function preview(Request $request): View
    {
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'meta_description' => 'nullable|string'
        ]);

        $page = (object) [
            'title' => $request->title,
            'content' => $request->content,
            'meta_description' => $request->meta_description,
            'slug' => Str::slug($request->title),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now()
        ];

        return view('admin.pages.preview', compact('page'));
    }
}