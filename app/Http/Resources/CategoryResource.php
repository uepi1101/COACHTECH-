<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/*
カテゴリをAPI(JSON)で返すときの形を決めるクラス
DBの列を全部出さず、必要な項目だけ抜き出す
*/
class CategoryResource extends JsonResource
{

    /*
    1件分のデータを配列(→JSON)に変換する
    */
    public function toArray(Request $request): array{
        return [
            'id'      => $this->id,//カテゴリid
            'content' => $this->content,//カテゴリ名
        ];
    }
}