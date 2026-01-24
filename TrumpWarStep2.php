<?php


$CARD_RANKS = ['2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K', 'A'];
$SUITS = [ 'スペード', 'ハート', 'ダイヤ', 'クラブ'];

    function getCardStrength($rank) {
    global $CARD_RANKS;
    return array_search($rank, $CARD_RANKS) + 2;
}

    function displayCard($card) {
    return $card['suit'] . 'の' . $card['rank'];
}

function createDeck() {
    global $SUITS, $CARD_RANKS;
    $deck = [];
    foreach ($SUITS as $suit) {
        foreach ($CARD_RANKS as $rank) {
            $deck[] = ['suit' => $suit, 'rank' => $rank];
        }
    }
    shuffle($deck);
    return $deck;
}

function dealCards($deck, $playerCount) {
    $hands = array_fill(0, $playerCount, []);
    $index = 0;
    foreach ($deck as $card) {
        $hands[$index % $playerCount][] = $card;
        $index++;
    }
    return $hands;
}

function playCard(&$hand) {
    return array_shift($hand);
}

function receiveCards(&$hand, $cards) {
    foreach ($cards as $card) {
        $hand[] = $card;
    }
}

// 判定の結果を 1, 2, 3 で返すように変更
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
    
    if ($tieCount > 1) {
        return 3; // 引き分けは3
    }
    return $winnerIndex + 1; // プレイヤー1なら1、プレイヤー2なら2を返す
}

// メイン処理

echo "戦争を開始します。\n";

$deck = createDeck();
$hands = dealCards($deck, 2);
$player1Hand = $hands[0];
$player2Hand = $hands[1];

echo "カードが配られました。\n";

$fieldCards = [];

while (count($player1Hand) > 0 && count($player2Hand) > 0) {
    echo "戦争！\n";
    
    $card1 = playCard($player1Hand);
    $card2 = playCard($player2Hand);
    
    echo "プレイヤー1のカードは" . displayCard($card1) . "です。\n";
    echo "プレイヤー2のカードは" . displayCard($card2) . "です。\n";
    
    $fieldCards[] = $card1;
    $fieldCards[] = $card2;
    
    $winner = determineWinner([$card1, $card2]);
    
    if ($winner === 3) {
        echo "引き分けです。\n";
    } else {
        shuffle($fieldCards); 
        $num = count($fieldCards);
        
        if ($winner === 1) {
            echo "プレイヤー1が勝ちました。プレイヤー1はカードを{$num}枚もらいました。\n";
            receiveCards($player1Hand, $fieldCards);
        } else {
            echo "プレイヤー2が勝ちました。プレイヤー2はカードを{$num}枚もらいました。\n";
            receiveCards($player2Hand, $fieldCards);
        }
        $fieldCards = []; 
    }
}

// 終了後の表示
if (count($player1Hand) === 0) {
    echo "プレイヤー1の手札がなくなりました。\n";
} else {
    echo "プレイヤー2の手札がなくなりました。\n";
}

$p1Count = count($player1Hand);
$p2Count = count($player2Hand);

echo "プレイヤー1の手札の枚数は{$p1Count}枚です。プレイヤー2の手札の枚数は{$p2Count}枚です。\n";

if ($p1Count > $p2Count) {
    echo "プレイヤー1が1位、プレイヤー2が2位です。\n";
} else {
    echo "プレイヤー2が1位、プレイヤー1が2位です。\n";
}

echo "戦争を終了します。\n";