<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

// アプリ全体の「異常時（エラー）の出し方」を決める共通ブロック
class Handler extends ExceptionHandler
{
    // ログや画面戻しのときに消しておく機密項目（パスワード類）
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    // 異常が起きたときのルールを登録する場所
    public function register(): void
    {
        // 記録（ログ保存など）のフック（今は初期状態のまま）
        $this->reportable(function (Throwable $e) {
            //
        });

        // API（/api/...）の404エラーだけ、JSONで返すようにする
        $this->renderable(function (NotFoundHttpException $e, Request $request) {
            // URLが /api/... のときだけ
            if ($request->is('api/*')) {
                return response()->json([
                    'message' => 'データが見つかりませんでした。',
                ], 404);
            }
        });
    }
}