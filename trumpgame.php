<?php

// 1. 準備：52枚の配列を作る
// 日本語での考え方：4つのマーク（スート）それぞれに、1から13の数字を割り当てる
$suits = ['S', 'H', 'D', 'C']; // スペード、ハート、ダイヤ、クラブ
$cards = [];

foreach ($suits as $suit) {
    // range(1, 13) は [1, 2, 3, ..., 13] という配列を自動生成する
    foreach (range(1, 13) as $number) {
        // $cardsという大きな箱に、1枚ずつの情報を追加していく
        $cards[] = ['suit' => $suit, 'number' => $number];
    }
}
// この時点で $cards には $52$ 枚のデータが入っている

// 2. シャッフルする
// 日本語での考え方：山札をバラバラに混ぜる
shuffle($cards); // PHP標準関数のshuffleに配列を渡すだけで、中身がランダムに入れ替わる

// 3. 二人に配る
// 日本語での考え方：山札を半分（26枚ずつ）に割って、プレイヤーAとBに持たせる
// array_chunkは、配列を指定した数（26）ごとに切り分ける関数
$dividedCards = array_chunk($cards, 26);

$playerA_deck = $dividedCards[0]; // 最初の26枚
$playerB_deck = $dividedCards[1]; // 残りの26枚

// 確認用：配られた枚数を表示
echo "プレイヤーAの持ち札: " . count($playerA_deck) . "枚\n";
echo "プレイヤーBの持ち札: " . count($playerB_deck) . "枚\n";