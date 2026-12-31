<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// タグデータをAPI(JSON)で返すときの形を決めるクラス
// DBの列を全部出さず、必要な項目だけ抜き出す
class TagResource extends JsonResource{
    public function toArray(Request $request): array{
        return [
            'id'   => $this->id,//タグid
            'name' => $this->name,//タグ名
        ];
    }
}