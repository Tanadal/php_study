<?php

// --- 設定（データ） ---
$CARD_RANKS = ['2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K', 'A'];
$SUITS = ['スペード', 'ハート', 'ダイヤ', 'クラブ'];

// カードの強さを数値(2〜14)に変換する関数
function getCardStrength($rank) {
    global $CARD_RANKS;
    // 配列のインデックス(0〜12)に2を足して強さを決定
    return array_search($rank, $CARD_RANKS) + 2;
}

// 表示用に「スペードのA」といった文字列を作る関数
function displayCard($card) {
    return $card['suit'] . 'の' . $card['rank'];
}

// 52枚の山札を作成してシャッフルする関数
function createDeck() {
    global $SUITS, $CARD_RANKS;
    $deck = [];
    foreach ($SUITS as $suit) {
        foreach ($CARD_RANKS as $rank) {
            // 連想配列形式で1枚ずつ追加
            $deck[] = ['suit' => $suit, 'rank' => $rank];
        }
    }
    shuffle($deck);
    return $deck;
}

// 山札をプレイヤーに交互に配る関数
function dealCards($deck, $playerCount) {
    // プレイヤー数分の空配列を作成
    $hands = array_fill(0, $playerCount, []);
    $index = 0;
    foreach ($deck as $card) {
        // 余り計算(%)を使って、0番目、1番目と交互に配る
        $hands[$index % $playerCount][] = $card;
        $index++;
    }
    return $hands;
}

// 手札の先頭から1枚出す関数（&は「参照渡し」：元の手札が減る）
function playCard(&$hand) {
    return array_shift($hand);
}

// 勝ったプレイヤーが場にあるカードを回収する関数
function receiveCards(&$hand, $cards) {
    foreach ($cards as $card) {
        $hand[] = $card; // 手札の末尾に1枚ずつ追加
    }
}

// 出されたカードを比較して勝者を判定する関数
function determineWinner($playedCards) {
    $maxStrength = 0;
    $winnerIndex = -1;
    $tieCount = 0;
    foreach ($playedCards as $index => $card) {
        $strength = getCardStrength($card['rank']);
        if ($strength > $maxStrength) {
            $maxStrength = $strength;
            $winnerIndex = $index;
            $tieCount = 1; // 暫定1位が1人
        } elseif ($strength === $maxStrength) {
            $tieCount++; // 同じ強さの人が現れた（引き分け候補）
        }
    }
    
    if ($tieCount > 1) {
        return 3; // 引き分けの場合は「3」を返す
    }
    return $winnerIndex + 1; // 勝ったプレイヤーの番号(1か2)を返す
}

// --- メイン処理（ゲーム進行） ---

echo "戦争を開始します。\n";

$deck = createDeck();
$hands = dealCards($deck, 2);
$player1Hand = $hands[0]; // プレイヤー1の手札(26枚)
$player2Hand = $hands[1]; // プレイヤー2の手札(26枚)

echo "カードが配られました。\n";

$fieldCards = []; // 戦争で出されたカードが一時的に溜まる場所

// どちらかの手札がなくなるまで繰り返す
while (count($player1Hand) > 0 && count($player2Hand) > 0) {
    echo "戦争！\n";
    
    // 1. 各プレイヤーがカードを出す
    $card1 = playCard($player1Hand);
    $card2 = playCard($player2Hand);
    
    echo "プレイヤー1のカードは" . displayCard($card1) . "です。\n";
    echo "プレイヤー2のカードは" . displayCard($card2) . "です。\n";
    
    // 2. 出されたカードを「場」に置く
    $fieldCards[] = $card1;
    $fieldCards[] = $card2;
    
    // 3. 判定
    $winner = determineWinner([$card1, $card2]);
    
    if ($winner === 3) {
        echo "引き分けです。\n";
        // 引き分け時は $fieldCards をそのままにして次のループへ（持ち越し）
    } else {
        shuffle($fieldCards); // 回収する前にシャッフル（戦術的要素）
        $num = count($fieldCards);
        
        if ($winner === 1) {
            echo "プレイヤー1が勝ちました。プレイヤー1はカードを{$num}枚もらいました。\n";
            receiveCards($player1Hand, $fieldCards);
        } else {
            echo "プレイヤー2が勝ちました。プレイヤー2はカードを{$num}枚もらいました。\n";
            receiveCards($player2Hand, $fieldCards);
        }
        $fieldCards = []; // 決着がついたので場を空にする
    }
}

// --- 最終結果発表 ---
// （以下省略）