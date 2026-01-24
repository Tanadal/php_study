<?php

//カードの強さ定義
$CARD_RANKS = ['2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K', 'A'];
$SUITS = ['ハート', 'ダイヤ', 'クラブ', 'スペード'];


function getCardStrength($Rank) {
    global $CARD_RANKS;
    return array_search($Rank, $CARD_RANKS) + 2;
}


// 関数: カードを表示

function displayCard($card) {
    return $card['suit'] . 'の' . $card['rank'];
}


// 関数: 52枚のカードを生成

function createDeck() {
    global $SUITS, $CARD_RANKS;
    $deck = [];
    
    foreach ($SUITS as $suit) {
        foreach ($CARD_RANKS as $rank) {
            $deck[] = [
                'suit' => $suit,
                'rank' => $Rank
            ];
        }
    }
    
    shuffle($deck);
    return $deck;
}


// 関数: カードを配る

function dealCards($deck, $playerCount) {
    $hands = [];
    for ($i = 0; $i < $playerCount; $i++) {
        $hands[$i] = [];
    }
    
    $index = 0;
    foreach ($deck as $card) {
        $hands[$index % $playerCount][] = $card;
        $index++;
    }
    
    return $hands;
}


// 関数: 手札からカードを1枚出す

function playCard(&$hand) {
    if (empty($hand)) {
        return null;
    }
    return array_shift($hand);
}


// 関数: カードを受け取る

function receiveCards(&$hand, $cards) {
    foreach ($cards as $card) {
        $hand[] = $card;
    }
}


// 関数: 勝者を判定

function determineWinner($playedCards) {
    $maxStrength = 0;
    $winnerIndex = -1;
    $tieCount = 0;
    
    foreach ($playedCards as $index => $card) {
        $strength = getCardStrength($card['rank']);
        
        if ($strength > $maxStrength) {
            $maxStrength = $strength;
            $winnerIndex = $index;
            $tieCount = 1;
        } elseif ($strength === $maxStrength) {
            $tieCount++;
        }
    }
    
    // 引き分けの場合は-1を返す
    return $tieCount > 1 ? -1 : $winnerIndex;
}


// メイン処理

echo "戦争を開始します。\n";

// デッキを作成
$deck = createDeck();

// カードを配る
$hands = dealCards($deck, 2);
$player1Hand = $hands[0];
$player2Hand = $hands[1];

echo "カードが配られました。\n";

// 場に出されたカード（累積）
$fieldCards = [];

// 決着がつくまでループ
while (true) {
    echo "戦争！\n";
    
    // プレイヤー1がカードを出す
    $card1 = playCard($player1Hand);
    if ($card1 === null) {
        echo "プレイヤー1の手札がなくなりました。\n";
        break;
    }
    echo "プレイヤー1のカードは" . displayCard($card1) . "です。\n";
    $fieldCards[] = $card1;
    
    // プレイヤー2がカードを出す
    $card2 = playCard($player2Hand);
    if ($card2 === null) {
        echo "プレイヤー2の手札がなくなりました。\n";
        break;
    }
    echo "プレイヤー2のカードは" . displayCard($card2) . "です。\n";
    $fieldCards[] = $card2;
    
    // 勝者を判定
    $playedCards = [$card1, $card2];
    $winnerIndex = determineWinner($playedCards);
    
    if ($winnerIndex === -1) {
        // 引き分け
        echo "引き分けです。\n";
        continue;  // もう一度カードを出す
    } else {
        // 勝者が決定
        if ($winnerIndex === 0) {
            echo "プレイヤー1が勝ちました。\n";
            receiveCards($player1Hand, $fieldCards);
        } else {
            echo "プレイヤー2が勝ちました。\n";
            receiveCards($player2Hand, $fieldCards);
        }
        break;
    }
}

echo "戦争を終了します。\n";