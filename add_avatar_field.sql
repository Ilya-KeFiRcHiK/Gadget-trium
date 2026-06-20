-- Добавление поля avatar в таблицу users для хранения аватарок пользователей
ALTER TABLE `users` ADD COLUMN IF NOT EXISTS `avatar` VARCHAR(255) DEFAULT NULL AFTER `phone`;

-- Комментарий:
-- Поле avatar хранит путь к файлу аватарки (например: 'uploads/avatars/user123_avatar.jpg')
-- Если NULL - используется аватарка по умолчанию (первая буква имени)