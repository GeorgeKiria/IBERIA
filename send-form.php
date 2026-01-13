<?php
// Настройки
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// ============================================
// ВАШИ НАСТРОЙКИ - ИЗМЕНИТЕ ЗДЕСЬ
// ============================================
$WHATSAPP_NUMBER = '79687026936';  // Номер WhatsApp (без + и пробелов)
$EMAIL_TO = 'iberiadance@mail.ru';  // Email для получения заявок
// ============================================

// Проверка метода запроса
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Метод не разрешен']);
    exit;
}

// Получение данных из формы
$parentName = isset($_POST['parentName']) ? trim($_POST['parentName']) : '';
$childName = isset($_POST['childName']) ? trim($_POST['childName']) : '';
$childAge = isset($_POST['childAge']) ? trim($_POST['childAge']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : 'Не указано';

// Валидация данных
$errors = [];

if (empty($parentName)) {
    $errors[] = 'Не указано имя родителя';
}

if (empty($childName)) {
    $errors[] = 'Не указано имя ребенка';
}

if (empty($childAge) || !is_numeric($childAge)) {
    $errors[] = 'Некорректный возраст ребенка';
}

if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Некорректный email';
}

if (empty($phone)) {
    $errors[] = 'Не указан телефон';
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Ошибка валидации', 'errors' => $errors]);
    exit;
}

// ============================================
// ОТПРАВКА НА EMAIL
// ============================================

$subject = '🎭 Новая заявка на запись в ансамбль "Иберия"';

// HTML версия письма
$htmlBody = "
<!DOCTYPE html>
<html lang='ru'>
<head>
    <meta charset='UTF-8'>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #FF6B35, #ff8555);
            color: white;
            padding: 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f9f9f9;
            padding: 20px;
            border: 1px solid #ddd;
        }
        .section {
            margin-bottom: 20px;
            padding: 15px;
            background: white;
            border-left: 4px solid #FF6B35;
        }
        .section-title {
            color: #FF6B35;
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 16px;
        }
        .info-row {
            margin: 8px 0;
            padding: 5px 0;
        }
        .label {
            font-weight: bold;
            color: #555;
        }
        .value {
            color: #333;
        }
        .footer {
            background: #333;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 0 0 10px 10px;
            font-size: 12px;
        }
        .whatsapp-btn {
            display: inline-block;
            background: #25D366;
            color: white;
            padding: 12px 24px;
            border-radius: 25px;
            text-decoration: none;
            margin: 10px 0;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class='header'>
        <h1>🎭 Новая заявка на запись</h1>
        <p>Танцевальный ансамбль «Иберия»</p>
    </div>

    <div class='content'>
        <div class='section'>
            <div class='section-title'>👨‍👩‍👧 ИНФОРМАЦИЯ О РОДИТЕЛЕ</div>
            <div class='info-row'>
                <span class='label'>Имя родителя:</span>
                <span class='value'>{$parentName}</span>
            </div>
            <div class='info-row'>
                <span class='label'>📧 Email:</span>
                <span class='value'><a href='mailto:{$email}'>{$email}</a></span>
            </div>
            <div class='info-row'>
                <span class='label'>📱 Телефон:</span>
                <span class='value'><a href='tel:{$phone}'>{$phone}</a></span>
            </div>
        </div>

        <div class='section'>
            <div class='section-title'>👶 ИНФОРМАЦИЯ О РЕБЕНКЕ</div>
            <div class='info-row'>
                <span class='label'>Имя ребенка:</span>
                <span class='value'>{$childName}</span>
            </div>
            <div class='info-row'>
                <span class='label'>Возраст:</span>
                <span class='value'>{$childAge} лет</span>
            </div>
        </div>

        <div class='section'>
            <div class='section-title'>💬 СООБЩЕНИЕ</div>
            <div class='info-row'>
                <p style='margin: 10px 0; line-height: 1.6;'>{$message}</p>
            </div>
        </div>

        <div style='text-align: center; margin-top: 20px;'>
            <a href='https://wa.me/{$WHATSAPP_NUMBER}?text=" . urlencode("Здравствуйте! По заявке: {$parentName}, {$childName}, {$childAge} лет, тел: {$phone}") . "' class='whatsapp-btn'>
                💬 Ответить в WhatsApp
            </a>
        </div>
    </div>

    <div class='footer'>
        <p>Дата отправки: " . date('d.m.Y в H:i:s') . "</p>
        <p>IP адрес: " . $_SERVER['REMOTE_ADDR'] . "</p>
    </div>
</body>
</html>
";

// Заголовки письма
$headers = array();
$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-type: text/html; charset=utf-8';
$headers[] = "From: Сайт Иберия <noreply@iberia-dance.ru>";
$headers[] = "Reply-To: {$email}";
$headers[] = "X-Mailer: PHP/" . phpversion();

// Отправка письма
$mailSent = mail($EMAIL_TO, $subject, $htmlBody, implode("\r\n", $headers));

// ============================================
// ОТПРАВКА В WHATSAPP
// ============================================

// Формируем сообщение для WhatsApp
$whatsappMessage = "🎭 *НОВАЯ ЗАЯВКА В АНСАМБЛЬ ИБЕРИЯ*\n\n";
$whatsappMessage .= "👨‍👩‍👧 *РОДИТЕЛЬ:*\n";
$whatsappMessage .= "• Имя: {$parentName}\n";
$whatsappMessage .= "• Email: {$email}\n";
$whatsappMessage .= "• Телефон: {$phone}\n\n";
$whatsappMessage .= "👶 *РЕБЕНОК:*\n";
$whatsappMessage .= "• Имя: {$childName}\n";
$whatsappMessage .= "• Возраст: {$childAge} лет\n\n";
$whatsappMessage .= "💬 *СООБЩЕНИЕ:*\n{$message}\n\n";
$whatsappMessage .= "⏰ " . date('d.m.Y в H:i:s');

// Создаем ссылку для WhatsApp
$whatsappUrl = "https://api.whatsapp.com/send?phone={$WHATSAPP_NUMBER}&text=" . urlencode($whatsappMessage);

// Сохраняем информацию об успешной отправке
$whatsappSent = true; // WhatsApp открывается на клиенте, поэтому считаем что отправлено

// ============================================
// ОТПРАВКА КОПИИ ЗАЯВИТЕЛЮ
// ============================================

if ($mailSent) {
    $clientSubject = 'Ваша заявка в ансамбль "Иберия" получена ✅';
    $clientBody = "
    <!DOCTYPE html>
    <html lang='ru'>
    <head>
        <meta charset='UTF-8'>
        <style>
            body {
                font-family: Arial, sans-serif;
                line-height: 1.6;
                color: #333;
                max-width: 600px;
                margin: 0 auto;
            }
            .header {
                background: linear-gradient(135deg, #FF6B35, #ff8555);
                color: white;
                padding: 20px;
                text-align: center;
                border-radius: 10px 10px 0 0;
            }
            .content {
                padding: 20px;
                background: #f9f9f9;
                border: 1px solid #ddd;
                border-top: none;
            }
            .highlight {
                background: #fff;
                padding: 15px;
                border-left: 4px solid #FF6B35;
                margin: 15px 0;
            }
            .footer {
                background: #333;
                color: white;
                padding: 15px;
                text-align: center;
                border-radius: 0 0 10px 10px;
                font-size: 12px;
            }
        </style>
    </head>
    <body>
        <div class='header'>
            <h1>🎭 Спасибо за вашу заявку!</h1>
        </div>
        <div class='content'>
            <p>Здравствуйте, <strong>{$parentName}</strong>!</p>
            <p>Мы получили вашу заявку на запись <strong>{$childName}</strong> ({$childAge} лет) в танцевальный ансамбль <strong>«Иберия»</strong>.</p>

            <div class='highlight'>
                <p><strong>📱 Наш менеджер свяжется с вами в ближайшее время!</strong></p>
                <p>Мы позвоним по указанному телефону: <strong>{$phone}</strong></p>
            </div>

            <p><strong>Если у вас есть срочные вопросы, свяжитесь с нами:</strong></p>
            <ul>
                <li>📧 Email: <a href='mailto:{$EMAIL_TO}'>{$EMAIL_TO}</a></li>
                <li>📱 WhatsApp: <a href='https://wa.me/{$WHATSAPP_NUMBER}'>+7 (968) 702-69-36</a></li>
                <li>☎️ Телефон: +7 (968) 702-69-36</li>
                <li>📍 Адрес: ул. Большой Овчинниковский переулок, 24с4</li>
            </ul>

            <p>С нетерпением ждем встречи с вами и вашим ребенком!</p>
            <p>С уважением,<br><strong>Команда ансамбля «Иберия» 🎭</strong></p>
        </div>
        <div class='footer'>
            <p>Это автоматическое письмо, отвечать на него не нужно.</p>
        </div>
    </body>
    </html>
    ";

    $clientHeaders = array();
    $clientHeaders[] = 'MIME-Version: 1.0';
    $clientHeaders[] = 'Content-type: text/html; charset=utf-8';
    $clientHeaders[] = "From: Ансамбль Иберия <{$EMAIL_TO}>";

    mail($email, $clientSubject, $clientBody, implode("\r\n", $clientHeaders));
}

// ============================================
// ОТВЕТ КЛИЕНТУ
// ============================================

if ($mailSent) {
    http_response_code(200);
    echo json_encode([
        'success' => true,
        'message' => 'Заявка успешно отправлена! Мы свяжемся с вами в ближайшее время.',
        'whatsappUrl' => $whatsappUrl  // Ссылка для открытия WhatsApp (опционально)
    ]);
} else {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => 'Ошибка при отправке заявки. Пожалуйста, попробуйте позже или свяжитесь с нами напрямую по телефону +7 (968) 702-69-36'
    ]);
}
?>
