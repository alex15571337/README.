<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

include('db.php');

// Исправленный запрос с защитой от SQL-инъекций
$user_id = $_SESSION['user_id'];
$stmt = $con->prepare("SELECT * FROM reservations WHERE user_id = ? ORDER BY date DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$query = $stmt->get_result();

if(!$query) die('Ошибка запроса: ' . $con->error);

$i = 0;
?>
<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>История бронирований - Я буду кушать</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }
        
        body {
            background: #f5f5f5;
            min-height: 100vh;
        }
        
        .main-nav {
            background: white;
            padding: 1rem 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }
        
        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            color: #333;
        }
        
        .nav-links {
            display: flex;
            gap: 1.5rem;
        }
        
        .nav-links a {
            color: #667eea;
            text-decoration: none;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            transition: background 0.3s ease;
        }
        
        .nav-links a:hover {
            background: #f0f0f0;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .history-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
            border-top: 4px solid #2ecc71;
        }
        
        .history-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .history-header h1 {
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .history-header p {
            color: #666;
        }
        
        .request-card {
            background: #f9f9f9;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid #2ecc71;
        }
        
        .request-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }
        
        .request-card h2 {
            color: #333;
        }
        
        .status-badge {
            padding: 0.3rem 0.8rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: bold;
        }
        
        .status-new {
            background: #d4edda;
            color: #155724;
        }
        
        .status-completed {
            background: #d1ecf1;
            color: #0c5460;
        }
        
        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }
        
        .info-item {
            display: flex;
            flex-direction: column;
        }
        
        .info-label {
            font-weight: bold;
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.3rem;
        }
        
        .info-value {
            color: #333;
            font-size: 1rem;
        }
        
        .admin-message {
            background: #fff3cd;
            border: 1px solid #ffeaa7;
            border-radius: 5px;
            padding: 1rem;
            margin-top: 1rem;
        }
        
        .no-requests {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
        
        .actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            justify-content: center;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            background: #2ecc71;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 500;
            transition: background 0.3s ease;
            border: none;
            cursor: pointer;
            display: inline-block;
            text-align: center;
        }
        
        .btn:hover {
            background: #27ae60;
        }
        
        .btn-secondary {
            background: #667eea;
        }
        
        .btn-secondary:hover {
            background: #5a6fd8;
        }
        
        .review-section {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid #e1e1e1;
        }
        
        .review-btn {
            background: #3498db;
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
        
        .review-btn:hover {
            background: #2980b9;
        }
        
        .review-form {
            display: none;
            margin-top: 1rem;
        }
        
        .review-form textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e1e1e1;
            border-radius: 8px;
            font-size: 1rem;
            margin-bottom: 0.5rem;
            resize: vertical;
            min-height: 100px;
        }
    </style>
</head>
<body>
    <nav class='main-nav'>
        <div class='nav-container'>
            <div class='logo'>🍽️ Я буду кушать</div>
            <nav class='nav-links'>
                <a href='create.php'>Новое бронирование</a>
                <?php if(isset($_SESSION['admin']) && $_SESSION['admin']): ?>
                    <a href='admin.php'>Панель администратора</a>
                <?php endif; ?>
                <a href='logout.php'>Выйти</a>
            </nav>
        </div>
    </nav>

    <div class='container'>
        <div class='history-card'>
            <div class='history-header'>
                <h1>Мои бронирования</h1>
                <p>История ваших заказов и текущие брони</p>
            </div>

            <?php
            while($request = $query->fetch_assoc()) {
                $i++;
                $status_class = '';
                switch($request['status']) {
                    case 'Новое': $status_class = 'status-new'; break;
                    case 'Посещение состоялось': $status_class = 'status-completed'; break;
                    case 'Отменено': $status_class = 'status-cancelled'; break;
                    default: $status_class = 'status-new';
                }
                
                // Проверяем, можно ли оставить отзыв
                $can_review = $request['status'] == 'Посещение состоялось' && empty($request['review']);
                ?>
                
                <div class='request-card'>
                    <div class='request-header'>
                        <h2>Бронирование #<?= $i ?></h2>
                        <?php if($request['status']): ?>
                            <span class='status-badge <?= $status_class ?>'>
                                <?= htmlspecialchars($request['status']) ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    
                    <div class='info-grid'>
                        <div class='info-item'>
                            <span class='info-label'>Дата и время</span>
                            <span class='info-value'><?= htmlspecialchars($request['date']) ?></span>
                        </div>
                        
                        <div class='info-item'>
                            <span class='info-label'>Количество гостей</span>
                            <span class='info-value'><?= htmlspecialchars($request['guests']) ?> чел.</span>
                        </div>
                        
                        <div class='info-item'>
                            <span class='info-label'>Контактный телефон</span>
                            <span class='info-value'><?= htmlspecialchars($request['phone']) ?></span>
                        </div>
                        
                        <div class='info-item'>
                            <span class='info-label'>Статус</span>
                            <span class='info-value'><?= htmlspecialchars($request['status'] ?: 'Новое') ?></span>
                        </div>
                    </div>
                    
                    <?php if($request['admin_message']): ?>
                        <div class='admin-message'>
                            <strong>Сообщение администратора:</strong><br>
                            <?= htmlspecialchars($request['admin_message']) ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($request['review']): ?>
                        <div class='review-section'>
                            <strong>Ваш отзыв:</strong><br>
                            <?= htmlspecialchars($request['review']) ?>
                        </div>
                    <?php elseif($can_review): ?>
                        <div class='review-section'>
                            <button class='btn review-btn' onclick="toggleReviewForm(<?= $request['id'] ?>)">Оставить отзыв</button>
                            <div class='review-form' id='review-form-<?= $request['id'] ?>'>
                                <textarea placeholder='Поделитесь вашими впечатлениями о посещении...' id='review-text-<?= $request['id'] ?>'></textarea>
                                <button class='btn' onclick="submitReview(<?= $request['id'] ?>)">Отправить отзыв</button>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php
            }

            if($i === 0): ?>
                <div class='no-requests'>
                    <h3>У вас пока нет бронирований</h3>
                    <p>Создайте свое первое бронирование столика</p>
                </div>
            <?php endif; ?>

            <div class='actions'>
                <a href='create.php' class='btn'>Создать новое бронирование</a>
                <a href='index.html' class='btn btn-secondary'>На главную</a>

            </div>
        </div>
    </div>

    <script>
        function toggleReviewForm(requestId) {
            const form = document.getElementById('review-form-' + requestId);
            form.style.display = form.style.display === 'block' ? 'none' : 'block';
        }
        
        function submitReview(requestId) {
            const reviewText = document.getElementById('review-text-' + requestId).value;
            if (reviewText.trim() === '') {
                alert('Пожалуйста, введите текст отзыва');
                return;
            }
            
            // Отправка отзыва на сервер
            const formData = new FormData();
            formData.append('request_id', requestId);
            formData.append('review', reviewText);
            
            fetch('save_review.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                } else {
                    alert('Ошибка при сохранении отзыва');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Ошибка при сохранении отзыва');
            });
        }
    </script>
</body>
</html>