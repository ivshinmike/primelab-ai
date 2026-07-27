# PRIMELAB AI — лендинг

Лендинг агентства **PRIMELAB AI** — AI-консалтинг, агентные системы, автоматизация бизнеса. Одностраничник: оффер, продуктовая линейка, кейсы, процесс работы, форма заявки.

## Демо

- Продакшн: [https://primelab-ai.com/](https://primelab-ai.com/)
- GitHub Pages: _опционально, включается в настройках репозитория_

## Скриншоты

- Десктоп: [docs/screenshot-desktop.png](docs/screenshot-desktop.png)
- Мобильный: [docs/screenshot-mobile.png](docs/screenshot-mobile.png)

## Стек

- HTML + CSS + JavaScript, без JS-фреймворков
- Небольшой PHP-обработчик формы на том же домене
- Шрифты локально: Inter, Manrope, Space Grotesk (`fonts/`)
- Иконки и манифест PWA в корне
- OG-изображение встроено для шеринга

## Структура файлов

```
primelab-ai/
├── index.html                       # корневой документ
├── offer.html                       # публичная оферта
├── privacy.html                     # политика конфиденциальности
├── registry.html                    # реестр обработок ПДн
├── api/
│   ├── lead.php                     # POST-обработчик заявки
│   └── lead_lib.php                 # серверная валидация и уведомление
├── tests/
│   └── lead_test.php                # серверные проверки формы
├── .htaccess                        # маршруты, кеширование и ограничения
├── 2026-07-05-primelab-landing-v2.html  # исходник, история версии
├── og.png                           # OG-изображение
├── favicon.ico
├── favicon-16x16.png
├── favicon-32x32.png
├── apple-touch-icon.png
├── android-chrome-192x192.png
├── android-chrome-512x512.png
├── site.webmanifest                 # PWA-манифест
├── fonts/                           # Inter, Manrope, Space Grotesk
├── docs/
│   ├── screenshot-desktop.png
│   ├── screenshot-mobile.png
│   └── README.md                    # процесс публикации (Beget + SFTP + Let's Encrypt)
├── .gitignore
├── LICENSE                          # All rights reserved
└── README.md
```

## Локальный запуск

Для просмотра статической части:

```bash
cd primelab-ai
python -m http.server 8000
# открыть http://localhost:8000
```

Отправка формы требует PHP-сервера и настроенного почтового транспорта. Без
него интерфейс честно покажет ошибку и предложит написать на корпоративный
email.

## Деплой

Процесс публикации описан в [docs/README.md](docs/README.md) — Beget + SFTP + Let's Encrypt. Исходник лендинга редактируется в `index.html`, после чего обновлённые файлы заливаются на хостинг.

## Лицензия

[All rights reserved](LICENSE). Репозиторий — портфолио выполненного проекта. Код публикуется для просмотра. Копирование, форк и переиспользование запрещены без письменного разрешения правообладателя.

## Контакты

PRIMELAB AI — [https://primelab-ai.com/](https://primelab-ai.com/)
