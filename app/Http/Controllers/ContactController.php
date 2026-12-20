<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{


    /*
    お問い合わせフォームの表示メソッド
    「public function showForm()」⇒フォーム表示用メソッド
    「return view('contact.from');」⇒contact/form.blade.phpを表示
    */
    public function showForm()
    {
        return view('contact.form');
    }

    /*送信処理をするメソッド（ユーザーに何を書かせたいのか）
    バリデーションで作成（名前やアドレスなどのデータが正しいものかチェックする為
    「required」を付けて、空（ユーザーが入力しないと）だと送信できないように
    */
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string',
        ]);

    /*
    完了画面にデータを渡す。
    今回の場合は教材のビューファイル form.blade.php に渡すように書く
    */
        return view('contact.thanks',[
            'name' => $validated['name'],
            'email' => $validated['email'],
            'message' => $validated['message'],
        ]);
    }
}
