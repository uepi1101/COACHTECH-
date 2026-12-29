<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'keyword'     => ['nullable', 'string', 'max:255'],
            'gender'      => ['nullable', 'integer', 'in:0,1,2,3'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'date'        => ['nullable', 'date'],
        ]);

        $query = Contact::with(['category', 'tags'])->latest();

        if (!empty($validated['keyword'])) {
            $kw = $validated['keyword'];
            $query->where(function ($q) use ($kw) {
                $q->where('first_name', 'like', "%{$kw}%")
                    ->orWhere('last_name', 'like', "%{$kw}%")
                    ->orWhere('email', 'like', "%{$kw}%");
            });
        }

        if (!empty($validated['gender'])) {
            // 0 または未指定は「すべて」
            $query->where('gender', $validated['gender']);
        }

        if (!empty($validated['category_id'])) {
            $query->where('category_id', $validated['category_id']);
        }

        if (!empty($validated['date'])) {
            $query->whereDate('created_at', $validated['date']);
        }

        $contacts = $query->paginate(10)->withQueryString();
        $categories = Category::all();
        $tags = Tag::all();

        return view('admin.index', compact('contacts', 'categories', 'tags'));
    }


    /**
     * 指定されたお問い合わせの詳細を表示する
     */
    public function show(Contact $contact): View
    {
           $contact->load(['category', 'tags']);

        return view('admin.show', compact('contact'));
    }


}