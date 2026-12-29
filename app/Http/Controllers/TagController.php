<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TagController extends Controller
{
    /**
     * 新しいタグを登録し、/admin にリダイレクトする
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:tags,name'],
        ]);

        Tag::create([
            'name' => $validated['name'],
        ]);

        return redirect()
            ->route('admin.index')
            ->with('status', 'タグを追加しました。');
    }

    /**
     * 指定されたタグの編集フォームを表示する
     */
    public function edit(Tag $tag): View
    {
        return view('admin.tags.edit', compact('tag'));
    }

    /**
     * 指定されたタグ名を更新し、/admin にリダイレクトする
     */
    public function update(Request $request, Tag $tag): RedirectResponse
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('tags', 'name')->ignore($tag->id),
            ],
        ]);

        $tag->update([
            'name' => $validated['name'],
        ]);

        return redirect()
            ->route('admin.index')
            ->with('status', 'タグを更新しました。');
    }
}