<?php
session_start();

$error = '';

if(isset($_SESSION['user_id'])){
	header('Location: history.php');
	exit();
}
if($_SERVER['REQUEST_METHOD'] == 'POST') {
	$name = $_POST['name'];
	$lastname = $_POST['lastname'];
	$phone = $_POST['phone'];
	$mail = $_POST['mail'];
	$login = $_POST['login'];
	$password = $_POST['password'];
	


	if(empty($name) || empty($lastname) || empty($phone) || empty($mail) || empty($login) || empty($password)){
		$error = 'Все поля обязательны для заполнения';
	}elseif(strlen($login) < 6){
		$error = 'Логин должен содержать не менее 6 символов';
	}elseif(!preg_match('/^[а-яА-ЯёЁ\s]+$/', $login)) {
		$error = 'Логин должен содержать только кириллические символы';
	}elseif(strlen($password) < 6){
		$error = 'Пароль должен содержать не менее 6 символов';
	}elseif(!preg_match('/^\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}$/', $phone)) {
		$error = 'Телефон должен быть в формате +7(XXX)-XXX-XX-XX';
	}elseif(!filter_var($mail, FILTER_VALIDATE_EMAIL)){
		$error = 'Некорректный формат email';
	}else {

		include('db.php');
		$check_query = $con->query("SELECT id FROM users WHERE login='$login'");
		if($check_query->num_rows > 0) {
			$error = 'Пользователь с таким логином уже существует';
		}else {
			$hashed_password = password_hash($password, PASSWORD_DEFAULT);
			$query = $con->query("INSERT INTO users (name, lastname, phone, mail, login, password) VALUES ('$name', '$lastname', '$phone', '$mail', '$login', '$hashed_password')");

			if($query) {
				header('Location: login.php?registered=1');
				exit();
			}else {
				$error = 'Ошибка при регистрации: ' . $con->error;
			}
		}
	}
}
?>
<!DOCTYPE html>
<html lang='ru'>
<head>
	<meta charset='UTF-8'>
	<meta name ='viewport' content='width-device-width, initiial-scale=1.0'>
	<title> Регистрация - Я буду кушать </title>
	<style>
		* {
			margin: 0;
			padding: 0;
			box-sizing: border-box;
			font-family: 'Alial', sans-serif;
		}

		body {
			background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
			min-height: 100vh;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 1rem;
		}

		.register-container {
			background: white;
			border-radius: 15px;
			box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
			padding: 2rem;
			width: 100%;
			max-width: 500px;
		}

		.register-header {
			text-align: center;
			margin-bottom: 2rem;
		}

		.register-header h1 {
			color: #333;
			margin-bottom: 0.5rem;
		}

		.form-group {
			margin-bottom: 1rem;
		}
		label {
			display: block;
			margin-bottom: 0.5rem;
			color: #555;
			font-weight: 500;
		 }
		 input {
			width: 100%;
			padding: 0.75rem;
			border: 2px solid #e1e1e1;
			border-radius: 8px;
			font-size: 1rem;
			transition: border-color 0.3s ease;
		 }

		 input:focus {
			outline: none;
			border-color: #667eea;
		 }

		 .btn {
			width: 100%;
			padding: 0.75rem;
			background: #667eea;
			color: white;
			border: none;
			border-radius: 8px;
			font-size: 1rem;
			font-weight: 500;
			cursor: pointer;
			transition: background 0.3s ease;
		 }

		 .error {
			background: #fee;
			color: #c33;
			padding: 0.75rem;
			border-radius: 8px;
			margin-bottom: 1rem;
			border: 1px solid #fcc;
		}

		.btn:hover {
			background: #5a6fd8; /* Только изменение фона */
		}

		 .login-link {
			text-align: center;
			margin-top: 1rem;
			color: #666;
		 }

		 .login-link a {
			color: #667eea;
			text-decoration: none;
		 }
	</style>
</head>

<body>
	<div class = 'register-container'>
		<div class = 'register-header'>
		<h1> Регистрация </h1>
		<p> Создайте аккаунт для бронирования столиков</p>	
		</div>

		<?php if($error): ?>
			<div class = 'error'> <?php echo htmlspecialchars($error); ?></div>
		<?php endif; ?>

		<form method = 'POST' action=''>
			<div class = 'form-group'>
				<label for='name'> Имя* </label>
				<input type="text" id ='name' name='name' value = "<?php echo isset($_POST ['name']) ? htmlspecialchars($_POST['name']) : ''; ?>" required>
			</div>

			<div class = 'form-group'>
				<label for='lastname'> Фамилия* </label>
				<input type="text" id ='lastname' name='lastname' value = "<?php echo isset($_POST ['lastname']) ? htmlspecialchars($_POST['lastname']) : ''; ?>" required>
			</div>

			
			<div class="form-group">
                <label for="phone">Телефон*</label>
                <input type="tel" id="phone" name="phone" placeholder="+7(XXX)-XXX-XX-XX" 
                       pattern="\+7\(\d{3}\)-\d{3}-\d{2}-\d{2}" 
                       value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="mail">Email*</label>
                <input type="mail" id="mail" name="mail" value="<?php echo isset($_POST['mail']) ? htmlspecialchars($_POST['mail']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="login">Логин* (кириллица, от 6 символов)</label>
                <input type="text" id="login" name="login" pattern="[а-яА-ЯёЁ\s]{6,}" 
                       value="<?php echo isset($_POST['login']) ? htmlspecialchars($_POST['login']) : ''; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="password">Пароль* (от 6 символов)</label>
                <input type="password" id="password" name="password" minlength="6" required>
            </div>
            
            <button type="submit" class="btn">Зарегистрироваться</button>
        </form>

		<div class = 'login-link'>
			Уже есть аккаунт? <a href ='login.php'> Войти </a>
		</div>
	</div>
</body>
</html>