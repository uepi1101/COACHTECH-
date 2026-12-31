<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

// お問い合わせ1件分を、API(JSON)で返すときの「出力フォーマット」を決める
class ContactResource extends JsonResource{
    // 1件分のデータを、JSON変換前の配列に並べ替える処理
    public function toArray(Request $request): array
    {
        return [
            'id'         => $this->id,//お問い合わせid
            // カテゴリがすでに手元にあるときだけ、追加読込なしで整形して出す（なければ丸ごと省略）
            'category'   => new CategoryResource($this->whenLoaded('category')),
            'first_name' => $this->first_name,//名前
            'last_name'  => $this->last_name,//苗字
            'gender'     => $this->gender,//性別
            'email'      => $this->email,//メールアドレス
            'tel'        => $this->tel,//電話番号
            'address'    => $this->address,//住所
            'building'   => $this->building,//建物名
            'detail'     => $this->detail,//詳細
            // タグがすでに手元にあるときだけ、追加読込なしで整形して出す（なければ丸ごと省略）
            'tags'       => TagResource::collection($this->whenLoaded('tags')),
            'created_at' => $this->created_at,//作成日時
            'updated_at' => $this->updated_at,//更新日時
        ];
    }
}