<?php
// Card.php を作って、このクラスから始めましょう
class Card {
    private string $suit;
    private string $rank;
    
    public function __construct(string $suit, string $rank) {
        $this->suit = $suit;
        $this->rank = $rank;
    }

    // カードの強さを数値で返すメソッド
    public function getStrength(): int {
        $ranks = [
            'A' => 1,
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
            'K' => 13
        ];
        return $ranks[$this->rank];
    }

    // カードを文字列表現するメソッド
    public function __toString(): string {
        return $this->suit . $this->rank;
    }
}