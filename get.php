<?php
$connect = new mysqli('server.mysql', 'user_mysql', '12345', 'some_db');

class UNI
{
    function get($opt)
    {
        $result = [];
        $rows = $GLOBALS['connect']->query($opt);
        while ($row = @mysqli_fetch_array($rows, MYSQLI_ASSOC)) {
            $result[] = $row;
        }
        return $result;
    }
}

if (isset($_POST['get'])) {

    $json = $_POST['arr'];

    $get = UNI::get('SELECT id, name, date FROM table');
    $json['table'] = $get;

    $json['imgs'] = [
        "https://omycod.ru/page/test/img/2.jpg",
        "https://omycod.ru/page/test/img/3.jpg",
        "https://omycod.ru/page/test/img/4.jpg"
    ];

    echo json_encode($json);
} else if (isset($_POST['someget'])) {

    echo false;
}
