

<?php

// カードとランクの配列を作成
$Card_Ranks = ['2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K', 'A'];
$Marks = [
    'スペード', 'ハート', 'ダイヤ', 'クラブ'];  

// 各ランクに重み付けを設定　
$values = [
    '2' => 2,　
    '3' => 3,
    '4' => 4,
    '5' => 5,
    '6' => 6,
    '7' => 7,
    '8' => 8,
    '9' => 9,
    '10' => 10,
    'J' => 11,
    'Q' => 12,
    'K' => 13,
    'A' => 14,
]; 

function createDeck($Card_Ranks, $Marks) {
    $deck = [];
    foreach ($Marks as $mark) {
        foreach ($Card_Ranks as $rank) {
            $deck[] = ['mark' => $mark, 'rank' => $rank];
        }
    }
    return $deck;
}
    // ★ ここで関数を呼び出してデッキを作成 
$fullDeck = createDeck($Card_Ranks, $Marks);

//中身確認
print_r($fullDeck);

// 作成したデッキをシャッフル
shuffle($fullDeck);

//deckを26枚ずつの2つの塊に分ける
$chunks = array_chunk($fullDeck, 26);
$player1Cards = $chunks[0]; // プレイヤー1の手札
$player2Cards = $chunks[1]; // プレイヤー2の手札


 // --- 戦闘開始（例として1枚目同士を比較） ---
$p1Card = array_shift($player1Cards); // P1の山札の先頭を引く
$p2Card = array_shift($player2Cards); // P2の山札の先頭を引く

echo "プレイヤー1のカード: " . $p1Card['mark'] . "の" . $p1Card['rank'] . "\n";
echo "プレイヤー2のカード: " . $p2Card['mark'] . "の" . $p2Card['rank'] . "\n";

// 重み付けを使って強さを数値化
$p1Value = $values[$p1Card['rank']];
$p2Value = $values[$p2Card['rank']];

if ($p1Value > $p2Value) {
    echo "プレイヤー1が勝ちました！\n";
    // 勝ったP1が2枚のカードを手札の最後に追加
    $player1Cards[] = $p1Card;
    $player1Cards[] = $p2Card;
} elseif ($p1Value < $p2Value) {
    echo "プレイヤー2が勝ちました！\n";
    // 勝ったP2が2枚のカードを手札の最後に追加
    array_push($player2Cards, $p1Card, $p2Card);
} else {
    echo "引き分けです。\n";
    // プレイヤー1のカードを、プレイヤー1に戻す
    $player1Cards[] = $p1Card; 
    
    // プレイヤー2のカードを、プレイヤー2に戻す
    $player2Cards[] = $p2Card;
}

