<?php
session_start();

// Инициализируем переменные
$error = '';
$phone = '';

if(!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $date = $_POST['date'];
    $time = $_POST['time'];
    $guests = intval($_POST['guests']);
    $phone = $_POST['phone'];

    include('db.php');

    $datetime = $date . ' ' . $time;
    $user_id = $_SESSION['user_id'];

    $query = $con->query("INSERT INTO reservations (user_id, date, guests, phone) 
        VALUES ('$user_id', '$datetime', '$guests', '$phone')");
    
    if($query) {
        header('Location: history.php?created=1');
        exit();
    } else {
        $error = 'Ошибка при создании бронирования: ' . $con->error;
    }
}
?>

<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <title>Бронирование столика - Я буду кушать</title>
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
            max-width: 600px;
            margin: 0 auto;
            padding: 0 1rem;
        }
        
        .booking-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
            border-top: 4px solid #667eea;
        }
        
        .booking-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .booking-header h1 {
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .booking-header p {
            color: #666;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #555;
            font-weight: 500;
        }
        
        input, select {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e1e1e1;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .datetime-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }
        
        .btn {
            width: 100%;
            padding: 0.75rem;
            background: #667eea;
            color: white;
            border: none;
            text-decoration: none;
            text-align: center;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        
        .btn:hover {
            background: #5a6fd8;
        }
        
        .error {
            background: #fee;
            color: #c33;
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            border: 1px solid #fcc;
        }
        
        .actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            justify-content: center;
        }
        
        .btn-secondary {
            background: #2ecc71;
        }
        
        .btn-secondary:hover {
            background: #27ae60;
        }
    </style>
</head>
<body>
    <nav class='main-nav'>
        <div class='nav-container'>
            <div class='logo'>🍽️ Я буду кушать</div>
            <nav class='nav-links'>
                <a href='history.php'>Мои бронирования</a>
                <?php if(isset($_SESSION['admin']) && $_SESSION['admin']): ?>
                    <a href='admin.php'>Панель администратора</a>
                <?php endif; ?>
                <a href='logout.php'>Выйти</a>
            </nav>
        </div>
    </nav>
    
    <div class='container'>
        <div class='booking-card'>
            <div class='booking-header'>
                <h1>Бронирование столика</h1>
                <p>Забронируйте столик в нашем ресторане</p>
            </div>

            <?php if(!empty($error)): ?>
                <div class='error'><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method='POST' action=''>
                <div class='form-group datetime-group'>
                    <div> 
                        <label for='date'>Дата*</label>
                        <input type='date' id='date' name='date' min="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div> 
                        <label for='time'>Время*</label>
                        <input type='time' id='time' name='time' min='10:00' max='22:00' required>
                    </div>
                </div>

                <div class='form-group'>
                    <label for='guests'>Количество гостей*</label>
                    <select id='guests' name='guests' required>
                        <option value=''>Выберите количество</option>
                        <?php for($i = 1; $i <= 10; $i++): ?>
                            <option value='<?php echo $i; ?>'><?php echo $i; ?> чел.</option>
                        <?php endfor; ?>
                    </select>
                </div>

                <div class='form-group'>
                    <label for='phone'>Контактный телефон*</label>
                    <input type='tel' id='phone' name='phone' placeholder='+7(XXX)-XXX-XX-XX'
                    pattern='\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}' 
                    value="<?php echo htmlspecialchars($phone); ?>" required>
                </div>

                <button type='submit' class='btn'>Забронировать столик</button>
            </form>

            <div class='actions'>
                <a href='history.php' class='btn btn-secondary'>Вернуться к бронированиям</a>
                <a href='index.html' class='btn' style='background: #95a5a6;'>На главную</a>
            </div>
        </div>
    </div>
</body>
</html>