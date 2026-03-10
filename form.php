<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Лабораторная работа №3</title>
    <style>
        body {
            margin: 0;
            padding: 30px 20px;
            background: #f8f0f2;
            font-family: 'Segoe UI', 'Arial', sans-serif;
            color: #3e2c33;
        }
        .container {
            max-width: 1300px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 28px;
            padding: 40px 45px;
            box-shadow: 0 12px 28px rgba(180, 100, 120, 0.15);
            border: 1px solid #f3d7df;
        }
        h1 {
            font-size: 2.4rem;
            font-weight: 500;
            color: #8f5a6b;
            text-align: center;
            margin-top: 0;
            margin-bottom: 15px;
            border-bottom: 2px solid #eed5dd;
            padding-bottom: 20px;
        }
        h2 {
            font-size: 1.8rem;
            font-weight: 450;
            color: #9d6b7a;
            margin: 45px 0 20px 0;
            border-bottom: 1px solid #eed5dd;
            padding-bottom: 8px;
        }
        
        /* СЕТКА ДЛЯ СКРИНШОТОВ */
        .screens {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 25px;
            margin: 25px 0 20px 0;
        }
        .screenshot-card {
            background: #fefafc;
            border-radius: 18px;
            padding: 16px;
            box-shadow: 0 6px 14px rgba(160, 100, 120, 0.08);
            border: 1px solid #f5e0e7;
        }
        .screenshot-card img {
            width: 100%;
            height: auto;
            border-radius: 12px;
            border: 2px solid #f3d7df;
            cursor: pointer;
        }
        .screenshot-card img:hover {
            border-color: #d8a7b9;
        }
        .screenshot-card p {
            margin: 14px 0 4px 0;
            font-weight: 500;
            color: #7c5565;
            text-align: center;
            background: #fcf2f6;
            padding: 8px 0;
            border-radius: 40px;
            border: 1px solid #f3d7df;
        }
        
        /* КОМАНДЫ */
        .command {
            background: #2a2226;
            color: #fad5e2;
            padding: 14px 22px;
            border-radius: 40px;
            font-family: 'Consolas', monospace;
            font-size: 1.1rem;
            margin: 20px 0;
            border: 1px solid #b3889b;
        }
        
        /* КОММЕНТАРИИ */
        .comment {
            background: #faf1f5;
            border-left: 6px solid #d8a7b9;
            border-radius: 12px;
            padding: 18px 24px;
            margin: 20px 0 30px;
            font-family: 'Consolas', monospace;
            line-height: 1.6;
            color: #3b2c32;
        }
        
        /* СООБЩЕНИЯ */
        .success {
            background: #d4edda;
            color: #155724;
            padding: 15px;
            border-radius: 40px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }
        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 15px;
            border-radius: 40px;
            margin-bottom: 20px;
            text-align: center;
            font-weight: 600;
        }
        
        /* СТИЛИ ДЛЯ ФОРМЫ */
        .form-section {
            margin-top: 50px;
            padding-top: 30px;
            border-top: 3px solid #eed5dd;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #8f5a6b;
            font-weight: 600;
        }
        .form-group input[type="text"],
        .form-group input[type="tel"],
        .form-group input[type="email"],
        .form-group input[type="date"],
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #f3d7df;
            border-radius: 10px;
            font-size: 16px;
        }
        .radio-group {
            display: flex;
            gap: 20px;
            padding: 10px 0;
        }
        .radio-group label {
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: normal;
        }
        select[multiple] {
            height: 150px;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        small {
            display: block;
            margin-top: 5px;
            color: #b28394;
        }
        button {
            width: 100%;
            padding: 15px;
            background: #d8a7b9;
            color: white;
            border: none;
            border-radius: 40px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
        }
        button:hover {
            background: #c48b9f;
        }
        .footer {
            margin-top: 60px;
            padding-top: 28px;
            border-top: 2px solid #eed5dd;
            text-align: center;
            color: #7b5868;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Лабораторная работа №3</h1>

        <!-- СООБЩЕНИЯ -->
        <?php if (isset($success)): ?>
            <div class="success"> Данные успешно сохранены!</div>
        <?php endif; ?>
        
        <?php if (!empty($error_messages)): ?>
            <div class="error">
                <?php foreach ($error_messages as $msg): ?>
                    <?php echo $msg; ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- СКРИНШОТЫ -->
        <h2>Ход выполнения работы</h2>

        <div class="screens">
            <div class="screenshot-card">
                <img src="screenshots/1.png" alt="mysql login" onclick="window.open(this.src)">
                <p>Скриншот 1 — Вход в MySQL</p>
            </div>
            <div class="screenshot-card">
                <img src="screenshots/2.png" alt="create tables" onclick="window.open(this.src)">
                <p>Скриншот 2 — Создание таблиц</p>
            </div>
        </div>

        <div class="screens">
            <div class="screenshot-card">
                <img src="screenshots/3.png" alt="success message" onclick="window.open(this.src)">
                <p>Скриншот 3 — Данные успешно сохранены</p>
            </div>
            <div class="screenshot-card">
                <img src="screenshots/4.png" alt="data in db" onclick="window.open(this.src)">
                <p>Скриншот 4 — Данные в таблице users</p>
            </div>
        </div>

        <!-- КОММЕНТАРИИ К СКРИНАМ -->
        <div class="comment">
            <strong>Скриншот 1:</strong> Подключение к серверу через SSH и вход в MySQL.<br>
            <strong>Скриншот 2:</strong> Создание трёх таблиц в 3-й нормальной форме: users, languages, user_languages.<br>
            <strong>Скриншот 3:</strong> Сообщение об успешном сохранении после отправки формы.<br>
            <strong>Скриншот 4:</strong> Проверка в БД — данные появились в таблице users.
        </div>

        <!-- ФОРМА -->
        <div class="form-section">
            <h2>Анкета</h2>

            <form action="index.php" method="POST">
                <div class="form-group">
                    <label for="full_name">ФИО:</label>
                    <input type="text" id="full_name" name="full_name" required placeholder="Иванов Иван Иванович">
                </div>

                <div class="form-group">
                    <label for="phone">Телефон:</label>
                    <input type="tel" id="phone" name="phone" required placeholder="+7 (999) 123-45-67">
                </div>

                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required placeholder="example@mail.ru">
                </div>

                <div class="form-group">
                    <label for="birth_date">Дата рождения:</label>
                    <input type="date" id="birth_date" name="birth_date" required>
                </div>

                <div class="form-group">
                    <label>Пол:</label>
                    <div class="radio-group">
                        <label><input type="radio" name="gender" value="male" required> Мужской</label>
                        <label><input type="radio" name="gender" value="female" required> Женский</label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="languages">Любимые языки программирования:</label>
                    <select name="languages[]" id="languages" multiple required>
                        <?php
                        try {
                            $pdo = new PDO('mysql:host=localhost;dbname=u82463;charset=utf8', 'u82463', '3694173');
                            $stmt = $pdo->query('SELECT id, name FROM languages ORDER BY name');
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['name']) . '</option>';
                            }
                        } catch (PDOException $e) {
                            echo '<option value="">Ошибка загрузки языков</option>';
                        }
                        ?>
                    </select>
                    <small>Зажмите Ctrl для выбора нескольких</small>
                </div>

                <div class="form-group">
                    <label for="bio">Биография:</label>
                    <textarea id="bio" name="bio" required placeholder="Расскажите о себе..."></textarea>
                </div>

                <div class="form-group">
                    <label>
                        <input type="checkbox" name="agreed_to_terms" value="1" required> Я ознакомлен(а) с контрактом
                    </label>
                </div>

                <button type="submit">Сохранить</button>
            </form>
        </div>
        
        <div class="footer">
            <p>Студент: u82463</p>
        </div>
    </div>

    <script>
        document.querySelectorAll('.screenshot-card img').forEach(img => {
            img.addEventListener('click', function() {
                window.open(this.src, '_blank');
            });
        });
    </script>
</body>
</html>