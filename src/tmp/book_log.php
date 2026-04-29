<?php 

function createReview()
{
    echo '読書ログを登録してください。' . PHP_EOL;
        echo '書籍名:';
        $title = trim(fgets(STDIN)); 
        echo '著者名:';
        $author = trim(fgets(STDIN));
        echo '読書状況:';
        $status = trim(fgets(STDIN));
        echo '評価:';
        $rating = trim(fgets(STDIN));
        echo '感想:';
        $impression = trim(fgets(STDIN));
        
        return [
            'title' => $title,
            'author' => $author,
            'status' => $status,
            'rating' => $rating,
            'impression' => $impression
        ];
        echo '登録が完了しました。' . PHP_EOL . PHP_EOL;
}

function displayReviews($reviews)
{
    echo '読書ログを表示します。' . PHP_EOL;
    foreach ($reviews as $review) {
        echo '書籍名:' . $review['title'] . PHP_EOL;
        echo '著者名:' . $review['author'] . PHP_EOL;
        echo '読書状況:' . $review['status'] . PHP_EOL;
        echo '評価:' . $review['rating'] . PHP_EOL;
        echo '感想:' . $review['impression'] . PHP_EOL;
        echo '------------------' . PHP_EOL;
    }
}

$reviews = [];

function display_menu() {
    echo '1.読書ログの登録' . PHP_EOL;
    echo '2.読書ログの表示' . PHP_EOL;
    echo '9.終了' . PHP_EOL;
    echo '番号を選択してください(1,2,9): ';
}

while (true) {
    display_menu();
    $number = trim(fgets(STDIN)); // 標準入力から値を取得して変数に代入する // fgets(STDIN)は標準入力から値を取得する関数で、trim()は文字列の前後の空白を削除する関数です。

    if ($number === '1') {
        $reviews[] = createReview();
    } elseif($number === '2') {
        displayReviews($reviews);
    } elseif($number === '9') {
        echo '終了します。' . PHP_EOL;
        break;
                        
    } else {
        echo '無効な番号が選択されました。' . PHP_EOL;
    }
}



    // echo '読書ログを表示します。' . PHP_EOL;
    // echo $culumn[0] . ':' . $title . PHP_EOL; 
    // echo $culumn[1] . ':' . $author . PHP_EOL;
    // echo $culumn[2] . ':' . $status . PHP_EOL;
    // echo $culumn[3] . ':' . $rating . PHP_EOL;
    // echo $culumn[4] . ':' . $impression . PHP_EOL;








/* echo "書籍名:銀河鉄道の夜" . PHP_EOL;
echo "著者名:宮沢賢治" . PHP_EOL;
echo "読書状況:未読" . PHP_EOL;
echo "評価:5" . PHP_EOL;
echo "感想:とても感動した。" . PHP_EOL; 
 */

?>

