<?php

function fizz_buzz() {
    for ($i = 1; $i <= 100; $i++) {
        // 3かつ5の倍数（15の倍数）の判定
        if ($i % 3 === 0 && $i % 5 === 0) {
            echo "FizzBuzz";
        } 
        // 3の倍数の判定
        elseif ($i % 3 === 0) {
            echo "Fizz";
        } 
        // 5の倍数の判定
        elseif ($i % 5 === 0) {
            echo "Buzz";
        } 
        // それ以外
        else {
            echo $i;
        }

        // 最後にカンマとスペースを入れて見やすくする（100の後は付けない工夫）
        if ($i < 100) {
            echo ", ";
        }
    }
}

// 実行
fizz_buzz();
echo PHP_EOL; // 最後に改行を入れる