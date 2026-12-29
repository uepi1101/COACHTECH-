<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactRequest;
use App\Models\Category;
use App\Models\Contact;
use App\Models\Tag;
use Illuminate\Support\Facades\DB;

class ContactController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('contact.index', compact('categories', 'tags'));
    }

    public function confirm(StoreContactRequest $request)
    {
        $validated = $request->validated();
        $category = Category::findOrFail($validated['category_id']);
        $tags = Tag::whereIn('id', $validated['tag_ids'] ?? [])->get();

        $request->session()->put('contact.input', $validated);

        return view('contact.confirm', compact('validated', 'category', 'tags'));
    }

    public function store(StoreContactRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated) {
            $contact = Contact::create([
                'category_id' => $validated['category_id'],
                'first_name'  => $validated['first_name'],
                'last_name'   => $validated['last_name'],
                'gender'      => $validated['gender'],
                'email'       => $validated['email'],
                'tel'         => $validated['tel'],
                'address'     => $validated['address'],
                'building'    => $validated['building'] ?? null,
                'detail'      => $validated['detail'],
            ]);

            if (!empty($validated['tag_ids'])) {
                $contact->tags()->sync($validated['tag_ids']);
            }
        });

        $request->session()->forget('contact.input');

        return redirect()->route('contact.thanks');
    }

    public function thanks()
    {
        return view('contact.thanks');
    }
}