<?php
class Poker_Hand {
    private $cards;

    public function __construct($cards) {
        $this->cards = $cards;
    }

    private function parseCards() {
        $ranks = [];
        $suits = [];
        foreach ($this->cards as $card) {
            preg_match('/(spade|heart|diamond|club)(\d+)/', $card, $matches);
            if (count($matches) === 3) {
                $suits[] = $matches[1];
                $ranks[] = $matches[2];
            }
        }
        return [$ranks, $suits];
    }

    public function evaluate() {
        list($ranks, $suits) = $this->parseCards();

        if (count($ranks) < 5 || count($suits) < 5) {
            return "Illegal hand";
        }

        $rank_order = [
            '1'=>1,'2'=>2,'3'=>3,'4'=>4,'5'=>5,'6'=>6,'7'=>7,
            '8'=>8,'9'=>9,'10'=>10,'11'=>11,'12'=>12,'13'=>13
        ];
        $values = array_map(fn($r) => $rank_order[$r], $ranks);
        sort($values);

        $counts = array_count_values($values);
        $is_flush = (count(array_unique($suits)) === 1);
        $is_straight = false;
        if (count($values) === 5) {
            if ($values[4] - $values[0] === 4 && count(array_unique($values)) === 5) {
                $is_straight = true;
            }
            if ($values === [1, 10, 11, 12, 13]) {
                $is_straight = true;
                $is_royal = true;
            } else {
                $is_royal = false;
            }
        } else {
            $is_royal = false;
        }

        if ($is_flush && isset($is_royal) && $is_royal) {
            return "Royal Straight Flush";
        }

        if ($is_straight && $is_flush) return "Straight Flush";
        if (in_array(4, $counts)) return "Four Card";
        if (in_array(3, $counts) && in_array(2, $counts)) return "Full House";
        if ($is_flush) return "Flush";
        if ($is_straight) return "Straight";
        if (in_array(3, $counts)) return "Three Card";
        if (count(array_filter($counts, fn($c) => $c === 2)) === 2) return "Two Pair";
        if (in_array(2, $counts)) return "One Pair";
        return "None";
    }
}

$result = "";
$cards = [];
$is_illegal = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    for ($i = 1; $i <= 5; $i++) {
        $suit = $_POST["suit$i"] ?? "";
        $number = $_POST["number$i"] ?? "";
        if ($suit === "" || $number === "") {
            $is_illegal = true;
            break;
        }
        $cards[] = $suit . $number;
    }

    if (!$is_illegal && count($cards) !== count(array_unique($cards))) {
        $is_illegal = true;
    }

    if ($is_illegal) {
        $result = "Illegal hand";
    } else {
        $hand = new Poker_Hand($cards);
        $result = $hand->evaluate();
    }
}
?>




