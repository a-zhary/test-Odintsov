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

    $get = UNI::get('YOU_MySQL_CODE'); // Предположим есть таблица "table". Впишите сюда MySQL запрос чтобы получить колонки (id, name и date)
    //$arr['table'] = $get;

    $json['table'] = [
        'id' => 1,
        'name' => 'new',
        'date' => '2022.05.16'
    ]; // Т.к. таблица предполагаемая, то симулируем.

    $json['imgs'] = [
        "https://omycod.ru/page/test/img/2.jpg",
        "https://omycod.ru/page/test/img/3.jpg",
        "https://omycod.ru/page/test/img/4.jpg"
    ];

    echo true; // в echo верните ответом $json в json формате
} else if (isset($_POST['someget'])) {

    echo false;
}
