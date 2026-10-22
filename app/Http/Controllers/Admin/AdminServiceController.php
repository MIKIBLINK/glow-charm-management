<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Service;
use App\Models\StaffProfile;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminServiceController extends Controller
{
    public function index(Request $request)
    {
        $query = Service::with(['category', 'staffProfiles.user']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $services = $query->latest()->paginate(15)->withQueryString();
        $categories = Category::ofType('service')->get();

        return view('admin.services.index', compact('services', 'categories'));
    }

    public function create()
    {
        $categories = Category::ofType('service')->active()->get();
        $staffMembers = StaffProfile::with('user')->where('is_available', true)->get();
        return view('admin.services.create', compact('categories', 'staffMembers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', Rule::exists('categories', 'id')->where('type', 'service')->where('is_active', true)],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'staff' => 'nullable|array',
            'staff.*' => 'exists:staff_profiles,id',
        ]);

        DB::transaction(function () use ($request, $validated) {
            $imagePath = null;
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('services', 'public');
            }

            $service = Service::create([
                'category_id' => $validated['category_id'],
                'name' => $validated['name'],
                'slug' => $this->uniqueSlug($validated['name']),
                'description' => $validated['description'] ?? null,
                'duration_minutes' => $validated['duration_minutes'],
                'price' => $validated['price'],
                'image_path' => $imagePath,
                'is_active' => $request->boolean('is_active', true),
                'is_featured' => $request->boolean('is_featured', false),
            ]);

            if (!empty($validated['staff'])) {
                $service->staffProfiles()->sync($validated['staff']);
            }

            AuditService::log(Auth::user(), 'create_service', Service::class, $service->id);
        });

        return redirect()->route('admin.services.index')->with('success', 'Service created successfully.');
    }

    public function edit(int $id)
    {
        $service = Service::with('staffProfiles')->findOrFail($id);
        $categories = Category::ofType('service')->get();
        $staffMembers = StaffProfile::with('user')->get();

        return view('admin.services.edit', compact('service', 'categories', 'staffMembers'));
    }

    public function update(Request $request, int $id)
    {
        $service = Service::findOrFail($id);

        $validated = $request->validate([
            'category_id' => ['required', Rule::exists('categories', 'id')->where('type', 'service')],
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'duration_minutes' => 'required|integer|min:15|max:480',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'staff' => 'nullable|array',
            'staff.*' => 'exists:staff_profiles,id',
        ]);

        $oldImage = $service->image_path;
        DB::transaction(function () use ($service, $request, $validated) {

            if ($request->hasFile('image')) {
                $service->image_path = $request->file('image')->store('services', 'public');
            }

            $service->category_id = $validated['category_id'];
            $service->name = $validated['name'];
            $service->description = $validated['description'] ?? null;
            $service->duration_minutes = $validated['duration_minutes'];
            $service->price = $validated['price'];
            $service->is_active = $request->boolean('is_active', true);
            $service->is_featured = $request->boolean('is_featured', false);
            $service->save();

            $service->staffProfiles()->sync($validated['staff'] ?? []);

            AuditService::log(Auth::user(), 'update_service', Service::class, $service->id);
        });

        if ($request->hasFile('image') && $oldImage && Storage::disk('public')->exists($oldImage)) {
            Storage::disk('public')->delete($oldImage);
        }

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    public function toggleStatus(int $id)
    {
        $service = Service::findOrFail($id);
        $service->is_active = !$service->is_active;
        $service->save();

        return back()->with('success', "Service status changed to " . ($service->is_active ? 'Active' : 'Inactive') . ".");
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'service';
        $slug = $base;
        $suffix = 2;
        while (Service::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $suffix++;
        }
        return $slug;
    }
}
