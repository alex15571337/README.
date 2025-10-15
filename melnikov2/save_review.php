<?php
session_start();

if(!isset($_SESSION['user_id'])) {
    header('HTTP/1.1 403 Forbidden');
    echo json_encode(['success' => false, 'message' => 'Не авторизован']);
    exit();
}

include('db.php');

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $request_id = intval($_POST['request_id']);
    $review = trim($_POST['review']);
    $user_id = $_SESSION['user_id'];
    
    // Проверяем, что бронирование принадлежит пользователю и статус "Посещение состоялось"
    $check_query = $con->prepare("SELECT id FROM reservations WHERE id = ? AND user_id = ? AND status = 'Посещение состоялось'");
    $check_query->bind_param("ii", $request_id, $user_id);
    $check_query->execute();
    $result = $check_query->get_result();
    
    if($result->num_rows > 0 && !empty($review)) {
        $update_query = $con->prepare("UPDATE reservations SET review = ? WHERE id = ?");
        $update_query->bind_param("si", $review, $request_id);
        
        if($update_query->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Ошибка базы данных']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Невозможно оставить отзыв для этого бронирования']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Неверный метод запроса']);
}
?>