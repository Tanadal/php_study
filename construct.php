<?php

//construct// クラスのGreetingを宣言
class Greeting {

   // プロパティを定義
   public $language;   // プロパティの$languageを定義

}

// クラスGreetingより、インスタンスの$japaneseを定義
$japanese = new Greeting;

// インスタンス$japaneseのプロパティ$languageについて、"こんにちは"を代入
$japanese->language = "こんにちは";   // publicなので、使用可能

// 関数echoを用いて表示
echo "挨拶は、" . $japanese->language . "です";  // 「挨拶は、こんにちはです」と表示される