<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>Электронный журнал КИТ</title>
    @vite('resources/css/app.css')
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
    <!-- AOS и иконки -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet"/>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet"/>

    <style>
        :root {
            --kit-blue: #0055A5;
            --kit-light: #E3F2FD;
            --kit-white: #ffffff;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: var(--kit-light);
            color: var(--kit-blue);
        }
        .navbar {
            background: var(--kit-blue);
        }
        .navbar-brand, .nav-link {
            color: var(--kit-white) !important;
        }
        .hero {
            background: linear-gradient(135deg, var(--kit-blue), #2376c8);
            color: var(--kit-white);
            padding: 100px 15px;
            text-align: center;
        }
        .hero h1 {
            font-size: 3rem;
            font-weight: 700;
        }
        .hero p {
            font-size: 1.25rem;
            margin-bottom: 1.5rem;
        }
        .btn-kit {
            background: var(--kit-white);
            color: var(--kit-blue);
            font-weight: 600;
            padding: 0.75rem 2rem;
            border-radius: 50px;
            transition: transform .3s, opacity .3s;
        }
        .btn-kit:hover {
            transform: scale(1.05);
            opacity: 0.9;
        }
        .feature-card {
            background: var(--kit-white);
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            padding: 2rem;
            transition: transform .3s;
        }
        .feature-card:hover {
            transform: translateY(-10px);
        }
        .section-title {
            font-size: 2rem;
            font-weight: 600;
            text-align: center;
            margin-bottom: 2rem;
            color: var(--kit-blue);
        }
        footer {
            background: var(--kit-blue);
            color: var(--kit-white);
            padding: 2rem 0;
        }
    </style>
</head>

<body>
@include('partials.header')

<!-- Герой-секция -->
<section class="hero" data-aos="fade-up">
    <h1>Электронный журнал КИТ</h1>
    <p>Учет успеваемости и посещаемости студентов ОВПОУ «КИТ»</p>
    <a href="{{ route('login') }}" class="btn btn-kit">Войти в систему</a>
</section>

<main class="container py-5">
    <!-- Функции системы -->
    <section id="features" data-aos="fade-up">
        <h2 class="section-title">Основные функции</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <i class="fas fa-user-shield fa-3x mb-3 text-primary"></i>
                    <h5>Администратор</h5>
                    <p>Управление пользователями, группами, предметами и экспорт данных в Excel/PDF.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <i class="fas fa-chalkboard-teacher fa-3x mb-3 text-primary"></i>
                    <h5>Преподаватель</h5>
                    <p>Ввод оценок, контроль посещаемости, домашние задания и статистика достижений.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card text-center">
                    <i class="fas fa-user-graduate fa-3x mb-3 text-primary"></i>
                    <h5>Студент</h5>
                    <p>Просмотр оценок, портфолио, загрузка сертификатов и рейтинг по баллам.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- О системе -->
    <section id="about" class="py-5" data-aos="fade-up">
        <h2 class="section-title">О системе</h2>
        <p class="mx-auto" style="max-width:800px;">
            Электронный журнал КИТ — это веб-платформа для автоматизации учёта успеваемости и посещаемости студентов Колледжа информационных технологий. Система позволяет администраторам, преподавателям и студентам взаимодействовать в режиме реального времени, упрощая процессы выставления оценок, контроля посещаемости и формирования портфолио достижений.
        </p>
    </section>

    <!-- Контакты -->
    <section id="contact" class="py-5 text-center" data-aos="fade-up">
        <h2 class="section-title">Контакты</h2>
        <p><i class="fas fa-envelope me-2"></i> <a href="mailto:info@kit-college.ru">info@kit-college.ru</a></p>
        <p><i class="fas fa-phone-alt me-2"></i> <a href="tel:+78121234567">+7 (812) 123‑45‑67</a></p>
    </section>
</main>

<footer>
    <div class="container text-center">
        &copy; {{ date('Y') }} ОБПОУ «Колледж информационных технологий» (КИТ)
    </div>
</footer>

<!-- Скрипты -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script>
    AOS.init({ duration: 800, once: true });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
