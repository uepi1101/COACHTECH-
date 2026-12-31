<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

/*
問い合わせ一覧の取得時に検索条件をチェックする
*/

class IndexContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'keyword'     => 'nullable|string|max:255',//検索ワード 空でもok、255文字まで
            'gender'      => 'nullable|integer|in:1,2,3',//性別 空でもok、1・2・3のどれか
            'category_id' => 'nullable|integer|exists:categories,id',//カテゴリID 空でもok、categoriesテーブルのidに存在する値
            'date'        => 'nullable|date',//日付 空でもok
            'page'        => 'nullable|integer|min:1',//ページ 空でもok、1以上
            'per_page'    => 'nullable|integer|min:1|max:100',//ページあたりの件数 空でもok、1以上100以下
        ];
    }

    public function messages(): array//ルールに引っかかったとき
    {
        return [
            'gender.in' => '性別の値が不正です',
        ];
    }


}
