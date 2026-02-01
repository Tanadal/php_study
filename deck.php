<?php
class Card {
    private string $suit;
    private string $rank;

    private const RANKS = ['2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K', 'A'];
    
    public function __construct(string $suit, string $rank) {
        $this->suit = $suit;
        $this->rank = $rank;
    }
    
    public function getStrength(): int {
        return array_search($this->rank, self::RANKS) + 2;
    }
    
    public function display(): string {
        return $this->suit . 'の' . $this->rank;
    }
}

class Deck {
    private const SUITS = ['ハート', 'ダイア','クラブ','スペード'];
    private const RANKS = ['2', '3', '4', '5','6', '7', '8', '9','10','J','Q','K','A'];

    private array $cards = [];

    public function __construct(){
        foreach (self::SUITS as $suit) {
            foreach (self::RANKS as $rank) {
                $this->cards[] = new Card($suit, $rank);
            }
        }
        
        // 確認用
        echo "生成されたカード数: " . count($this->cards) . "\n";
        echo "最初のカード: " . $this->cards[0]->display() . "\n";
        echo "最後のカード: " . $this->cards[51]->display() . "\n";
    }
}

// ここを追加！ ↓↓↓
echo "=== Cardのテスト ===\n";
$card = new Card('ダイア', 'K');
echo $card->display() . "\n";
echo "強さ: " . $card->getStrength() . "\n\n";

echo "=== Deckのテスト ===\n";
$deck = new Deck();  // ← これが無いとDeckのコンストラクタが実行されない