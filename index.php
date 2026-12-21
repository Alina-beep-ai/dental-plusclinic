<?php
session_start();

// Подключение к базе (твоя рабочая dental_db)
$host = 'localhost';
$dbname = 'dental_db';
$username = 'root';
$password = ''; // В XAMPP пароль обычно пустой
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Ошибка подключения к БД: " . $e->getMessage());
}

$message = '';

// Вход
if (isset($_POST['do_login'])) {
    $login = trim($_POST['login']);
    $pass = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && ($pass === $user['password'] || password_verify($pass, $user['password']))) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login'] = $user['login'];
        $_SESSION['role'] = $user['role'];
        header('Location: index.php?page=' . ($user['role'] === 'admin' ? 'admin' : 'profile'));
        exit;
    } else {
        header('Location: index.php?page=login&error=1');
        exit;
    }
}

// Выход
if (isset($_GET['page']) && $_GET['page'] === 'logout') {
    session_destroy();
    header('Location: index.php');
    exit;
}

// Запись на приём
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['book_appointment'])) {
    $fio = trim($_POST['fio'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $doctor_id = (int)($_POST['doctor_id'] ?? 0);
    $service_id = (int)($_POST['service_id'] ?? 0);
    $date = $_POST['date'] ?? '';
    $time = $_POST['time'] ?? '';

    if (!empty($fio) && !empty($phone) && $doctor_id > 0 && $service_id > 0 && !empty($date) && !empty($time)) {
        try {
            $check = $pdo->prepare("SELECT COUNT(*) FROM appointments WHERE doctor_id = ? AND appointment_date = ? AND appointment_time = ?");
            $check->execute([$doctor_id, $date, $time]);
            if ($check->fetchColumn() > 0) {
                throw new Exception("Это время у выбранного врача уже занято. Выберите другое.");
            }

            $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ?");
            $stmt->execute([$phone]);
            $existingUser = $stmt->fetch();

            if ($existingUser) {
                $uid = $existingUser['id'];
                $stmt = $pdo->prepare("UPDATE patients SET fio = ? WHERE user_id = ?");
                $stmt->execute([$fio, $uid]);
            } else {
                $stmt = $pdo->prepare("INSERT INTO users (login, password, role) VALUES (?, ?, 'patient')");
                $stmt->execute([$phone, password_hash('12345', PASSWORD_DEFAULT)]);
                $uid = $pdo->lastInsertId();

                $stmt = $pdo->prepare("INSERT INTO patients (user_id, fio, phone) VALUES (?, ?, ?)");
                $stmt->execute([$uid, $fio, $phone]);
            }

            $stmt = $pdo->prepare("SELECT id FROM patients WHERE user_id = ?");
            $stmt->execute([$uid]);
            $pid = $stmt->fetchColumn();

            $stmt = $pdo->prepare("INSERT INTO appointments (patient_id, doctor_id, service_id, appointment_date, appointment_time) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$pid, $doctor_id, $service_id, $date, $time]);

            $message = "<div class='alert success'>Вы успешно записаны на " . date('d.m.Y', strtotime($date)) . " в " . substr($time, 0, 5) . "!</div>";
        } catch (Exception $e) {
            $message = "<div class='alert error'>" . htmlspecialchars($e->getMessage()) . "</div>";
        }
    } else {
        $message = "<div class='alert error'>Пожалуйста, заполните все поля!</div>";
    }
}

// Данные из твоих таблиц
$doctors = [];
$services = [];
$appointments = [];

try {
    $doctors = $pdo->query("SELECT * FROM doctors")->fetchAll(PDO::FETCH_ASSOC);
    $services = $pdo->query("SELECT * FROM services")->fetchAll(PDO::FETCH_ASSOC);

    if (isset($_SESSION['user_id'])) {
        if (($_SESSION['role'] ?? '') === 'admin') {
            $sql = "SELECT a.*, d.fio as doctor_name, p.fio, p.phone 
                    FROM appointments a 
                    JOIN doctors d ON a.doctor_id = d.id 
                    JOIN patients p ON a.patient_id = p.id 
                    ORDER BY a.appointment_date DESC, a.appointment_time DESC";
            $appointments = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        } else {
            $sql = "SELECT a.*, d.fio as doctor_name, s.title as service_title 
                    FROM appointments a 
                    JOIN doctors d ON a.doctor_id = d.id 
                    JOIN services s ON a.service_id = s.id 
                    JOIN patients p ON a.patient_id = p.id 
                    WHERE p.user_id = ? 
                    ORDER BY a.appointment_date DESC";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$_SESSION['user_id']]);
            $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
} catch (Exception $e) {
    // если какой-то таблицы нет — сайт не падает
}

include 'includes/header.php';

$page = isset($_GET['page']) ? $_GET['page'] : 'home';

switch ($page) {
    case 'services': include 'pages/services.php'; break;
    case 'about':    include 'pages/about.php'; break;
    case 'booking':  include 'pages/booking.php'; break;
    case 'login':    include 'pages/login.php'; break;
    case 'profile':  include 'pages/profile.php'; break;
    case 'admin':    include 'pages/admin.php'; break;
    case 'doctor':
    case 'doctors':  include 'pages/doctor.php'; break;
    case 'prices':   include 'pages/prices.php'; break;
    case 'article-implant': include 'pages/article-implant.php'; break;
    case 'subscribe': include 'pages/subscribe.php'; break;
    default:         include 'pages/home.php'; break;
}

include 'includes/footer.php';
