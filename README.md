# FitZone — сайт фитнес-клуба

Учебный проект по дисциплине «Серверные технологии».

- информация о клубе, расписание, тарифы, контакты;
- галерея с фильтром по категориям и пагинацией;
- регистрация, вход, личный кабинет;
- покупка абонемента и его продление;
- заявки на пробную тренировку;
- админ-панель: заявки, подтверждение оплаты абонементов, фото;
- светлая и тёмная тема.

## Команда

| Роль | Участник | Задачи |
|---|---|---|
| Backend-разработчик | [qqiwikk](https://github.com/qqiwikk) | [#2](https://github.com/qqiwikk/fitzone/issues/2), [#3](https://github.com/qqiwikk/fitzone/issues/3), [#4](https://github.com/qqiwikk/fitzone/issues/4), [#7](https://github.com/qqiwikk/fitzone/issues/7), [#13](https://github.com/qqiwikk/fitzone/issues/13), [#17](https://github.com/qqiwikk/fitzone/issues/17), [#18](https://github.com/qqiwikk/fitzone/issues/18) |
| Frontend-разработчик | [Pavel0606](https://github.com/Pavel0606) | [#5](https://github.com/qqiwikk/fitzone/issues/5), [#6](https://github.com/qqiwikk/fitzone/issues/6), [#8](https://github.com/qqiwikk/fitzone/issues/8), [#9](https://github.com/qqiwikk/fitzone/issues/9), [#14](https://github.com/qqiwikk/fitzone/issues/14), [#19](https://github.com/qqiwikk/fitzone/issues/19) |
| Маркетолог | [Palal11](https://github.com/Palal11) | [#20](https://github.com/qqiwikk/fitzone/issues/20) |
| Тестировщик | [qqiwikk](https://github.com/qqiwikk) | [#10](https://github.com/qqiwikk/fitzone/issues/10), [#11](https://github.com/qqiwikk/fitzone/issues/11), [#15](https://github.com/qqiwikk/fitzone/issues/15), [#21](https://github.com/qqiwikk/fitzone/issues/21) |

[Доска проекта](https://github.com/users/qqiwikk/projects/2)

## Стек

| Часть | Технологии |
|---|---|
| Backend | PHP 8.5, Laravel 13, Eloquent, Blade, Sanctum, SQLite |
| Frontend | HTML5, CSS3, JavaScript (ES-модули) |
| Тесты | PHPUnit, `node:test` |
| Окружение | Laravel Herd, Composer, Git |

## Структура

```
backend/    Laravel: сайт на Blade и REST API
frontend/   клиент на JavaScript, работает через REST API
```

## Запуск

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
herd link fitzone-site
herd link fitzone-api
```

| Адрес | Что открывается |
|---|---|
| http://fitzone-site.test | сайт |
| http://fitzone-site.test/admin | админ-панель |
| http://fitzone-api.test/api | REST API |

## Доступы

| Что | Логин | Пароль |
|---|---|---|
| Администратор | `test@example.com` | `password` |
| Обычный пользователь | регистрация на `/register` | свой |
| База данных SQLite, `backend/database/database.sqlite` | не нужен | не нужен |

## Тесты

```bash
cd backend && php artisan test
cd frontend && npm test
```
