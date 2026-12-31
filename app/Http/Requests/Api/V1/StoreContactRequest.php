<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;

/*
新規登録する時の入力データの抜けチェック
*/

class StoreContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'first_name'  => 'required|string|max:255', // 姓 必須、文字、255文字以内
            'last_name'   => 'required|string|max:255', // 名 必須、文字、255文字以内
            'gender'      => 'required|integer|in:1,2,3', // 性別 必須、整数、1・2・3のどれか
            'email'       => 'required|string|email|max:255', // メールアドレス 必須、文字、メール形式、255文字以内
            'tel'         => 'required|string|regex:/^[0-9]{10,11}$/', // 電話番号 必須、文字、10〜11桁の数字
            'address'     => 'required|string|max:255', // 住所 必須、文字、255文字以内
            'building'    => 'nullable|string|max:255', // 建物名 任意、文字、255文字以内
            'category_id' => 'required|integer|exists:categories,id', // カテゴリID 必須、整数、categoriesテーブルのidに存在する値
            'detail'      => 'required|string|max:120', // 詳細 必須、文字、120文字以内
            'tag_ids'     => 'nullable|array', // タグID 任意、配列
            'tag_ids.*'   => 'integer|exists:tags,id', // タグIDの各要素 整数、tagsテーブルのidに存在する値
        ];
    }

    /*
    NGになったときの日本語メッセージ
    */
    public function messages(): array
    {
        return [
            'first_name.required' => '姓を入力してください',
            'last_name.required'  => '名を入力してください',
            'gender.in'           => '性別の値が不正です',
        ];
    }
}