<?php
    require_once "../config/db.php";

    if(!isset($_SESSION['user_id'])){
    die(json_encode([
    "error"=>"auth"
    ]));
    }

    $user_id = $_SESSION['user_id'];

    $data = json_decode(
    file_get_contents("php://input"),
    true
    );

    $bag_id = (int)$data['bag_id'];

    $stmt = $pdo->prepare("
    SELECT *
    FROM cart
    WHERE user_id=?
    AND bag_id=?
    ");

    $stmt->execute([
    $user_id,
    $bag_id
    ]);

    $item = $stmt->fetch();

    if($item){

    $pdo->prepare("
    UPDATE cart
    SET quantity=quantity+1
    WHERE id=?
    ")->execute([$item['id']]);

    }
    else{

    $pdo->prepare("
    INSERT INTO cart
    (user_id,bag_id)
    VALUES (?,?)
    ")->execute([
    $user_id,
    $bag_id
    ]);

    }

    echo json_encode([
    "success"=>true
]);