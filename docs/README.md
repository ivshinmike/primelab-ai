# PRIMELAB AI — процесс публикации лендинга

Краткое описание того, как лендинг PRIMELAB AI публикуется в продакшн. Использовалось для запуска `https://primelab-ai.com/`.

## 1. Домен

- Регистратор: Beget
- Домен: `primelab-ai.com`
- Срок и продление — в личном кабинете Beget

## 2. Хостинг

- Провайдер: Beget (виртуальный хостинг)
- FTP-аккаунт создаётся в панели Beget, пароль хранится в Bitwarden
- Корневая директория сайта: `~/primelab-ai.com/`

## 3. Загрузка файлов

Используется SFTP. Из `D:\myai\business\primelab-ai\` загружаются:

- `index.html`
- `og.png`
- `favicon.ico`, `favicon-16x16.png`, `favicon-32x32.png`
- `apple-touch-icon.png`, `android-chrome-192x192.png`, `android-chrome-512x512.png`
- `site.webmanifest`
- `fonts/` (вся папка)

Загрузка выполняется единым Python-скриптом с вводом пароля через stdin и HEAD-проверкой после каждого файла.

## 4. SSL

- Сертификат: Let's Encrypt (бесплатный)
- Выпускается в один клик в панели Beget
- После выпуска включается редирект HTTP → HTTPS

## 5. Проверка после деплоя

- `curl -I https://primelab-ai.com/` — статус 200, заголовки безопасности
- Открыть в браузере десктоп + мобильный, проверить вёрстку
- Lighthouse / PageSpeed — для оценки производительности
- Все иконки и манифест отдают 200

## 6. Обновление контента

1. Править `D:\myai\business\primelab-ai\index.html`
2. Залить через SFTP-скрипт
3. HEAD-проверка
4. Открыть в браузере, подтвердить визуально

## Связанные материалы

- Репозиторий лендинга: `D:\myai\business\primelab-ai\`
- Скилы публикации: `E:\Cowork\skills\primelab-beget-*.md`, `E:\Cowork\skills\primelab-landing-*.md`
- Memory по публикации: `E:\Cowork\memory\primelab\`
