<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\IndexContactRequest;
use App\Http\Requests\Api\V1\StoreContactRequest;
use App\Http\Requests\Api\V1\UpdateContactRequest;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;


//お問い合わせAPIの受付窓口（一覧・作成・詳細・更新・削除の5つの処理）

class ContactController extends Controller{
    
    // 【一覧・検索モード】条件に合うデータをページ分けしてJSONで返す
    public function index(IndexContactRequest $request): JsonResponse
        {
        $validated = $request->validated();// 入力チェック済みの検索条件だけを取り出す
        $perPage = $validated['per_page'] ?? 20;// 1ページあたりの表示件数（指定がなければ20件）

        $query = Contact::with(['category', 'tags']);// 先読み予約：カテゴリとタグも一緒にバッファへ読む準備

        // キーワード指定あり：姓・名・メールのどれかに部分一致で絞る
        if (!empty($validated['keyword'])) 
        {
            $keyword = $validated['keyword'];
            $query->where(function ($q) use ($keyword){
                $q->where('first_name', 'like', "%{$keyword}%")
                    ->orWhere('last_name', 'like', "%{$keyword}%")
                    ->orWhere('email', 'like', "%{$keyword}%");
            });
        }

        // 性別指定あり：一致するものだけ残す
        if (!empty($validated['gender'])) {
            $query->where('gender', $validated['gender']);
        }

        // カテゴリ指定あり：一致するものだけ残す
        if (!empty($validated['category_id'])) {
            $query->where('category_id', $validated['category_id']);
        }

        // 日付指定あり：作成日が一致するものだけ残す
        if (!empty($validated['date'])) {
            $query->whereDate('created_at', $validated['date']);
        }

        // 新しい順に並べて、指定件数ごとにページ分割して取得
        $contacts = $query->latest()->paginate($perPage);

        // 整形済みデータ（data）とページ情報（meta）を200（OK）で返す
        return response()->json([
            'data' => ContactResource::collection($contacts->items()),
            'meta' => [
                'current_page' => $contacts->currentPage(),
                'last_page'    => $contacts->lastPage(),
                'per_page'     => $contacts->perPage(),
                'total'        => $contacts->total(),
            ],
        ], 200);
    }


    //【新規登録モード】DBに保存し、タグを紐づけて201（作成完了）で返す
    public function store(StoreContactRequest $request): JsonResponse{
        $validated = $request->validated();//contactsテーブルに無いtag_idsを退避してから消す
        $tagIds = $validated['tag_ids'] ?? [];
        unset($validated['tag_ids']);

        //お問い合わせ本体をDBへ新規書き込み
        $contact = Contact::create($validated);//タグの紐づけを追加（PLC例え：レシピの追記）
        $contact->tags()->attach($tagIds);//返却用にカテゴリとタグをメモリへ読み込む
        $contact->load(['category', 'tags']);

        return (new ContactResource($contact))
            ->response()
            ->setStatusCode(201);
    }

    //【1件表示モード】指定された1件の詳細を返す
    public function show(Contact $contact): ContactResource{

        $contact->load(['category', 'tags']);// カテゴリとタグを読み込んでから返す

        return new ContactResource($contact);
    }

    public function update(UpdateContactRequest $request, Contact $contact): ContactResource{
        $validated = $request->validated();
        $tagIds = $validated['tag_ids'] ?? [];
        unset($validated['tag_ids']);


        $contact->update($validated);//本体の値を上書き
        $contact->tags()->sync($tagIds);//タグを総入れ替え（PLC例え：レシピ丸ごと差し替え）
        $contact->load(['category', 'tags']);//最新表示用にカテゴリとタグを読み込む

        return new ContactResource($contact);
    }

    //【削除モード】指定された1件を削除し、204（No Content）で返す
    public function destroy(Contact $contact): JsonResponse{
        $contact->delete();

        return response()->json(null, 204);
    }
}