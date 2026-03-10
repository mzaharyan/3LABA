<?php
header('Content-Type: text/html; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    if (!empty($_GET['save'])) {
        $success = true;
    }
    include('form.php');
    exit();
}

// Проверяем ошибки
$errors = FALSE;
$error_messages = [];

// 1. ФИО
if (empty($_POST['full_name'])) {
    $error_messages[] = 'Заполните ФИО.';
    $errors = TRUE;
} elseif (strlen($_POST['full_name']) > 150) {
    $error_messages[] = 'ФИО не может быть длиннее 150 символов.';
    $errors = TRUE;
} elseif (!preg_match('/^[a-zA-Zа-яА-ЯёЁ\s\-]+$/u', $_POST['full_name'])) {
    $error_messages[] = 'ФИО может содержать только буквы, пробелы и дефисы.';
    $errors = TRUE;
}

// 2. Телефон
if (empty($_POST['phone'])) {
    $error_messages[] = 'Заполните телефон.';
    $errors = TRUE;
} elseif (!preg_match('/^[0-9\-\+\s\(\)]+$/', $_POST['phone'])) {
    $error_messages[] = 'Телефон содержит недопустимые символы.';
    $errors = TRUE;
}

// 3. Email
if (empty($_POST['email'])) {
    $error_messages[] = 'Заполните email.';
    $errors = TRUE;
} elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
    $error_messages[] = 'Некорректный формат email.';
    $errors = TRUE;
}

// 4. Дата рождения
if (empty($_POST['birth_date'])) {
    $error_messages[] = 'Заполните дату рождения.';
    $errors = TRUE;
} elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['birth_date'])) {
    $error_messages[] = 'Неверный формат даты.';
    $errors = TRUE;
}

// 5. Пол
if (empty($_POST['gender'])) {
    $error_messages[] = 'Выберите пол.';
    $errors = TRUE;
} elseif (!in_array($_POST['gender'], ['male', 'female'])) {
    $error_messages[] = 'Некорректное значение пола.';
    $errors = TRUE;
}

// 6. Языки
if (empty($_POST['languages']) || !is_array($_POST['languages'])) {
    $error_messages[] = 'Выберите хотя бы один язык программирования.';
    $errors = TRUE;
}

// 7. Биография
if (empty($_POST['bio'])) {
    $error_messages[] = 'Заполните биографию.';
    $errors = TRUE;
}

// 8. Согласие
if (empty($_POST['agreed_to_terms'])) {
    $error_messages[] = 'Необходимо согласие с контрактом.';
    $errors = TRUE;
}

if ($errors) {
    include('form.php');
    exit();
}

// Сохранение в базу данных
$user = 'u82463';
$pass = '3694173';
$db = new PDO('mysql:host=localhost;dbname=u82463;charset=utf8', $user, $pass,
    [PDO::ATTR_PERSISTENT => true, PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);

try {
    $db->beginTransaction();
    
    $stmt = $db->prepare("INSERT INTO users (full_name, phone, email, birth_date, gender, bio, agreed_to_terms) 
                          VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([
        $_POST['full_name'],
        $_POST['phone'],
        $_POST['email'],
        $_POST['birth_date'],
        $_POST['gender'],
        $_POST['bio'],
        1
    ]);
    
    $user_id = $db->lastInsertId();
    
    $stmt = $db->prepare("INSERT INTO user_languages (user_id, language_id) VALUES (?, ?)");
    foreach ($_POST['languages'] as $language_id) {
        $stmt->execute([$user_id, $language_id]);
    }
    
    $db->commit();
    
} catch(PDOException $e) {
    $db->rollBack();
    $error_messages[] = 'Ошибка базы данных: ' . $e->getMessage();
    include('form.php');
    exit();
}

header('Location: index.php?save=1');
?>