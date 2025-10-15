<?php
session_start();

if(!isset($_SESSION['admin']) || !$_SESSION['admin']) {
    header('Location: login.php');
    exit();
}

// Подключаем базу данных
include('db.php');

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = mysqli_real_escape_string($con, $_POST['status']);
    $admin_message = mysqli_real_escape_string($con, $_POST['admin_message']);
    $request_id = intval($_POST['request_id']);
    
    $query = mysqli_query($con, "UPDATE reservations SET status='$status', admin_message='$admin_message' WHERE id=$request_id");
    if(!$query) die('update error: ' . mysqli_error($con));
    
    $_SESSION['success_message'] = "Заявка #{$request_id} успешно обновлена";
    header('Location: admin.php');
    exit();
}

// JOIN-запрос для получения бронирований с информацией о пользователях
$query = mysqli_query($con, "SELECT r.*, u.name, u.lastname, u.login, u.phone as user_phone, u.mail 
                            FROM reservations r 
                            INNER JOIN users u ON r.user_id = u.id 
                            ORDER BY r.date DESC");
if(!$query) die('query error: ' . mysqli_error($con));

$i = 0;
$num_rows = mysqli_num_rows($query);
?>

<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Панель администратора - Я буду кушать</title>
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
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .admin-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
            border-top: 4px solid #e74c3c;
        }
        
        .admin-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .admin-header h1 {
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .admin-header p {
            color: #666;
        }
        
        .request-card {
            background: #f9f9f9;
            border-radius: 10px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border-left: 4px solid #e74c3c;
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
            margin: 1rem 0;
        }
        
        .no-requests {
            text-align: center;
            padding: 3rem;
            color: #666;
        }
        
        .success-message {
            background: #d4edda;
            color: #155724;
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border: 1px solid #c3e6cb;
        }
        
        .admin-form {
            background: white;
            border-radius: 8px;
            padding: 1.5rem;
            margin-top: 1rem;
            border: 2px solid #e1e1e1;
        }
        
        .form-group {
            margin-bottom: 1rem;
        }
        
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            color: #555;
            font-weight: 500;
        }
        
        select, input, textarea {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e1e1e1;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        
        select:focus, input:focus, textarea:focus {
            outline: none;
            border-color: #e74c3c;
        }
        
        .btn {
            padding: 0.75rem 1.5rem;
            background: #e74c3c;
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
            background: #c0392b;
        }
        
        .btn-secondary {
            background: #667eea;
        }
        
        .btn-secondary:hover {
            background: #5a6fd8;
        }
        
        .actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            justify-content: center;
        }
    </style>
</head>
<body>
    <nav class='main-nav'>
        <div class='nav-container'>
            <div class='logo'>🍽️ Я буду кушать</div>
            <nav class='nav-links'>
                <a href='history.php'>Мои бронирования</a>
                <a href='create.php'>Новое бронирование</a>
                <a href='logout.php'>Выйти</a>
            </nav>
        </div>
    </nav>

    <div class='container'>
        <div class='admin-card'>
            <div class='admin-header'>
                <h1>Панель администратора</h1>
                <p>Управление бронированиями пользователей</p>
            </div>

            <?php if(isset($_SESSION['success_message'])): ?>
                <div class='success-message'>
                    <?= htmlspecialchars($_SESSION['success_message']) ?>
                </div>
                <?php unset($_SESSION['success_message']); ?>
            <?php endif; ?>

            <?php
            while($request = mysqli_fetch_assoc($query)) {
                $i++;
                $status_class = '';
                switch($request['status']) {
                    case 'Новое': $status_class = 'status-new'; break;
                    case 'Посещение состоялось': $status_class = 'status-completed'; break;
                    case 'Отменено': $status_class = 'status-cancelled'; break;
                    default: $status_class = 'status-new';
                }
                ?>
                
                <div class='request-card'>
                    <div class='request-header'>
                        <h2>Бронирование #<?= $i ?> от <?= htmlspecialchars($request['login']) ?></h2>
                        <?php if($request['status']): ?>
                            <span class='status-badge <?= $status_class ?>'><?= htmlspecialchars($request['status']) ?></span>
                        <?php endif; ?>
                    </div>
                    
                    <div class='info-grid'>
                        <div class='info-item'>
                            <span class='info-label'>Клиент</span>
                            <span class='info-value'><?= htmlspecialchars($request['name']) ?> <?= htmlspecialchars($request['lastname']) ?></span>
                        </div>
                        
                        <div class='info-item'>
                            <span class='info-label'>Телефон клиента</span>
                            <span class='info-value'><?= htmlspecialchars($request['user_phone']) ?></span>
                        </div>
                        
                        <div class='info-item'>
                            <span class='info-label'>Email</span>
                            <span class='info-value'><?= htmlspecialchars($request['mail']) ?></span>
                        </div>
                        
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
                    </div>
                    
                    <?php if($request['admin_message']): ?>
                        <div class='admin-message'>
                            <strong>Сообщение администратора:</strong><br>
                            <?= htmlspecialchars($request['admin_message']) ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if($request['review']): ?>
                        <div class='admin-message' style="background: #e8f5e8; border-color: #c8e6c9;">
                            <strong>Отзыв клиента:</strong><br>
                            <?= htmlspecialchars($request['review']) ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class='admin-form'>
                        <form action='' method='POST'>
                            <input type='hidden' name='request_id' value='<?= $request['id'] ?>'>
                            
                            <div class='form-group'>
                                <label class='form-label'>Статус бронирования</label>
                                <select name='status'>
                                    <option value='Новое' <?= $request['status'] == 'Новое' ? 'selected' : '' ?>>Новое</option>
                                    <option value='Посещение состоялось' <?= $request['status'] == 'Посещение состоялось' ? 'selected' : '' ?>>Посещение состоялось</option>
                                    <option value='Отменено' <?= $request['status'] == 'Отменено' ? 'selected' : '' ?>>Отменено</option>
                                </select>
                            </div>
                            
                            <div class='form-group'>
                                <label class='form-label'>Сообщение для клиента</label>
                                <textarea name='admin_message' placeholder='Введите сообщение для клиента...' rows='3'><?= htmlspecialchars($request['admin_message']) ?></textarea>
                            </div>
                            
                            <div class='form-group'>
                                <button type='submit' class='btn'>Сохранить изменения</button>
                            </div>
                        </form>
                    </div>
                </div>
            <?php
            }
           
            if($i === 0): ?>
                <div class='no-requests'>
                    <h3>Бронирований нет</h3>
                    <p>Здесь будут отображаться все бронирования пользователей</p>
                </div>
            <?php endif; ?>

            <div class='actions'>
                <a href='history.php' class='btn btn-secondary'>Вернуться к моим бронированиям</a>
                <a href='index.html' class='btn'>На главную</a>
            </div>
        </div>
    </div>
</body>
</html>