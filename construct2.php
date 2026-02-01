<?php

// 1. クラスの定義
class Greeting {
    public $language;

    // 「コンストラクタ」：インスタンスが作られた瞬間に自動で動く魔法のメソッド
    public function __construct($word) {
        $this->language = $word; // 渡された言葉を自分のデータとして保存する
    }

    public function say() {
        echo "挨拶は、" . $this->language . "です" . PHP_EOL;
    }
}

// 2. インスタンスの生成（この時、()の中に言葉を渡せる）
$japanese = new Greeting("こんにちは");
$english = new Greeting("Hello");

// 3. 実行
$japanese->say();
$english->say();