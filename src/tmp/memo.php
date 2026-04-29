<?php 

function display_menu() {
echo '1.新規入力' . PHP_EOL;
echo '2.メモ履歴' . PHP_EOL;
echo '9.終了する' . PHP_EOL;
echo '番号を選択してください(1,2,9): ';
}

function create_memo() {
    echo 'メモを登録してください。' . PHP_EOL;
    echo '日付:';
    $date = trim(fgets(STDIN)); // 標準入力から値を取得して変数に代入する // fgets(STDIN)は標準入力から値を取得する関数で、trim()は文字列の前後の空白を削除する関数です。
    echo 'タイトル:';
    $title = trim(fgets(STDIN)); // 標準入力から値を取得して変数に代入する // fgets(STDIN)は標準入力から値を取得する関数で、trim()は文字列の前後の空白を削除する関数です。
    echo '本文:';
    $body = trim(fgets(STDIN)); // 標準入力から値を取得して変数に代入する // fgets(STDIN)は標準入力から値を取得する関数で、trim()は文字列の前後の空白を削除する関数です。
    echo '登録が完了しました。' . PHP_EOL . PHP_EOL;

    return [
        'date' => $date,
        'title' => $title,
        'body' => $body
    ];
}

function display_memos($memos) {
    echo 'メモ履歴を表示します。' . PHP_EOL . PHP_EOL;
    foreach ($memos as $memo) {
        echo '日付:' . $memo['date'] . PHP_EOL;
        echo 'タイトル:' . $memo['title'] . PHP_EOL;
        echo '本文:' . $memo['body'] . PHP_EOL;
        echo '------------------' . PHP_EOL;
    }
}

$reviews = [];

while (true) {
    display_menu();
    $num = trim(fgets(STDIN)); // 標準入力から値を取得して変数に代入する // fgets(STDIN)は標準入力から値を取得する関数で、trim()は文字列の前後の空白を削除する関数です。


if ($num === '1') {
    $reviews[] = create_memo();
  } elseif ($num === '2') {
    display_memos($reviews);
} elseif ($num === '9') {
    echo '終了します。' . PHP_EOL;
    break;
} else {
    echo '無効な番号が選択されました。' . PHP_EOL;
}
}
?>