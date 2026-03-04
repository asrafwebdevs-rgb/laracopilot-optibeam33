<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Listing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ListingController extends Controller
{
    private function checkAuth()
    {
        if (!session('auth_user_id') || !in_array(session('auth_role'), ['admin', 'superadmin'])) {
            return redirect()->route('login')->with('error', 'Access denied.');
        }
        return null;
    }

    private function categories(): array
    {
        return ['Electronics', 'Furniture', 'Sports', 'Photography', 'Music', 'Appliances', 'Transport', 'Fashion', 'Books', 'Other'];
    }

    public function index(Request $request)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $query = Listing::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $listings   = $query->orderBy('created_at', 'desc')->paginate(9)->withQueryString();
        $categories = $this->categories();

        return view('admin.listings.index', compact('listings', 'categories'));
    }

    public function create()
    {
        if ($redirect = $this->checkAuth()) return $redirect;
        $categories = $this->categories();
        return view('admin.listings.create', compact('categories'));
    }

    public function store(Request $request)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'category'      => 'required|string|max:100',
            'price'         => 'nullable|numeric|min:0',
            'description'   => 'nullable|string|max:2000',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3072',
            'status'        => 'required|in:active,inactive,featured',
            'location'      => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:30',
        ]);

        if ($request->hasFile('image')) {
            $file               = $request->file('image');
            $filename           = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $validated['image'] = $file->storeAs('listings', $filename, 'public');
        }

        $validated['created_by'] = session('auth_user_id');

        Listing::create($validated);

        return redirect()->route('admin.listings.index')->with('success', 'Listing created successfully.');
    }

    public function show($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;
        $listing = Listing::findOrFail($id);
        return view('admin.listings.show', compact('listing'));
    }

    public function edit($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;
        $listing    = Listing::findOrFail($id);
        $categories = $this->categories();
        return view('admin.listings.edit', compact('listing', 'categories'));
    }

    public function update(Request $request, $id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $listing = Listing::findOrFail($id);

        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'category'      => 'required|string|max:100',
            'price'         => 'nullable|numeric|min:0',
            'description'   => 'nullable|string|max:2000',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3072',
            'status'        => 'required|in:active,inactive,featured',
            'location'      => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:30',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($listing->image && Storage::disk('public')->exists($listing->image)) {
                Storage::disk('public')->delete($listing->image);
            }
            $file               = $request->file('image');
            $filename           = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $validated['image'] = $file->storeAs('listings', $filename, 'public');
        } else {
            // If remove_image checkbox checked
            if ($request->boolean('remove_image')) {
                if ($listing->image && Storage::disk('public')->exists($listing->image)) {
                    Storage::disk('public')->delete($listing->image);
                }
                $validated['image'] = null;
            } else {
                unset($validated['image']);
            }
        }

        $listing->update($validated);

        return redirect()->route('admin.listings.index')->with('success', 'Listing updated successfully.');
    }

    public function destroy($id)
    {
        if ($redirect = $this->checkAuth()) return $redirect;

        $listing = Listing::findOrFail($id);

        if ($listing->image && Storage::disk('public')->exists($listing->image)) {
            Storage::disk('public')->delete($listing->image);
        }

        $listing->delete();

        return redirect()->route('admin.listings.index')->with('success', 'Listing deleted successfully.');
    }
}