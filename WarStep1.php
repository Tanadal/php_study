<?php

// ========================================
// Cardクラス: 1枚のカードを表現
// ========================================
class Card {
    private string $suit;  // スート（ハート、ダイヤなど）
    private string $rank;  // ランク（2, 3, ..., K, A）
    
    // カードの強さの順番を定義（配列の順番 = 強さ）
    private const RANKS = ['2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K', 'A'];
    
    // コンストラクタ: カードを作る時に呼ばれる
    public function __construct(string $suit, string $rank) {
        $this->suit = $suit;
        $this->rank = $rank;
    }
    
    // カードの強さを数値で返す（2=2, 3=3, ..., A=14）
    public function getStrength(): int {
        return array_search($this->rank, self::RANKS) + 2;
    }
    
    // カードを文字列で表示（例: "ハートの7"）
    public function display(): string {
        return $this->suit . 'の' . $this->rank;
    }
    
    // ランクを取得
    public function getRank(): string {
        return $this->rank;
    }
}

// ========================================
// Deckクラス: 52枚のカードを管理
// ========================================
class Deck {
    private const SUITS = ['ハート', 'ダイヤ', 'クラブ', 'スペード'];
    private const RANKS = ['2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K', 'A'];
    
    private array $cards = [];  // カードの配列
    
    // コンストラクタ: 52枚のカードを生成してシャッフル
    public function __construct() {
        // 4つのスート × 13のランク = 52枚
        foreach (self::SUITS as $suit) {
            foreach (self::RANKS as $rank) {
                $this->cards[] = new Card($suit, $rank);
            }
        }
        shuffle($this->cards);  // カードをシャッフル
    }
    
    // プレイヤー人数分にカードを配る
    public function dealCards(int $playerCount): array {
        $hands = array_fill(0, $playerCount, []);  // プレイヤー分の空配列を作る
        
        // カードを1枚ずつ順番に配る
        $index = 0;
        foreach ($this->cards as $card) {
            $hands[$index % $playerCount][] = $card;
            $index++;
        }
        
        return $hands;
    }
}

// ========================================
// Playerクラス: プレイヤーを表現
// ========================================
class Player {
    private string $name;        // プレイヤー名
    private array $hand = [];    // 手札
    
    public function __construct(string $name, array $hand = []) {
        $this->name = $name;
        $this->hand = $hand;
    }
    
    // 名前を取得
    public function getName(): string {
        return $this->name;
    }
    
    // 手札の一番上のカードを出す
    public function playCard(): ?Card {
        if (empty($this->hand)) {
            return null;  // 手札が無い場合はnullを返す
        }
        return array_shift($this->hand);  // 配列の先頭を取り出す
    }
    
    // カードを受け取る（手札の一番下に追加）
    public function receiveCards(array $cards): void {
        foreach ($cards as $card) {
            $this->hand[] = $card;
        }
    }
    
    // 手札の枚数を取得
    public function getHandCount(): int {
        return count($this->hand);
    }
    
    // 手札があるかチェック
    public function hasCards(): bool {
        return !empty($this->hand);
    }
}

// ========================================
// Gameクラス: ゲーム全体の進行を管理
// ========================================
class Game {
    private array $players = [];  // プレイヤーの配列
    
    // ゲームを開始
    public function start(): void {
        echo "戦争を開始します。\n";
        
        // デッキを作成
        $deck = new Deck();
        
        // 2人のプレイヤーを作成
        $hands = $deck->dealCards(2);
        $this->players[] = new Player('プレイヤー1', $hands[0]);
        $this->players[] = new Player('プレイヤー2', $hands[1]);
        
        echo "カードが配られました。\n";
        
        // 1回だけ戦争を行う（ステップ1の要件）
        $this->playOneBattle();
        
        echo "戦争を終了します。\n";
    }
    
    // 1回の戦闘を行う（引き分けの場合は決着がつくまで続ける）
    private function playOneBattle(): void {
        $fieldCards = [];  // 場に出されたカード
        
        // 決着がつくまでループ
        while (true) {
            echo "戦争！\n";
            
            $currentCards = [];  // 今回出されたカード
            
            // 各プレイヤーがカードを出す
            foreach ($this->players as $player) {
                $card = $player->playCard();
                if ($card === null) {
                    echo $player->getName() . "の手札がなくなりました。\n";
                    return;
                }
                $currentCards[] = ['player' => $player, 'card' => $card];
                $fieldCards[] = $card;
                echo $player->getName() . "のカードは" . $card->display() . "です。\n";
            }
            
            // 勝者を判定
            $winner = $this->determineWinner($currentCards);
            
            if ($winner === null) {
                // 引き分け
                echo "引き分けです。\n";
                continue;  // もう一度カードを出す
            } else {
                // 勝者が決定
                echo $winner->getName() . "が勝ちました。\n";
                $winner->receiveCards($fieldCards);
                break;
            }
        }
    }
    
    // 勝者を判定（引き分けの場合はnullを返す）
    private function determineWinner(array $currentCards): ?Player {
        $maxStrength = 0;
        $winners = [];
        
        // 最も強いカードを見つける
        foreach ($currentCards as $item) {
            $strength = $item['card']->getStrength();
            if ($strength > $maxStrength) {
                $maxStrength = $strength;
                $winners = [$item['player']];
            } elseif ($strength === $maxStrength) {
                $winners[] = $item['player'];
            }
        }
        
        // 勝者が1人なら勝者を返す、複数なら引き分けでnullを返す
        return count($winners) === 1 ? $winners[0] : null;
    }
}

// ========================================
// ゲーム実行
// ========================================
$game = new Game();
$game->start();