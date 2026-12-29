# Центр хирургии ТБС

Локальная копия сайта [centertbs.ru](https://centertbs.ru) на WordPress для редизайна.

## Запуск

Нужен Docker Desktop.

1. Положите SQL-дамп в `dump/luftcherma_tbs.sql` (в git дамп не хранится).
2. Скопируйте `wp-config.example.php` в `wp-config.php`.
3. Запустите контейнеры:

```bash
docker compose up -d
```

При первом старте MySQL сам импортирует дамп из `dump/`. Если база уже создана, импорт можно выполнить вручную:

```bash
docker compose exec -T db mysql -uwordpress -pwordpress wordpress < dump/luftcherma_tbs.sql
```

После импорта замените боевые URL на локальные:

```bash
docker compose run --rm --network center-tbs_default -v "%cd%":/var/www/html wordpress:cli-php8.2 search-replace "https://centertbs.ru" "http://localhost:8080" --all-tables --skip-columns=guid
```

- Сайт: http://localhost:8080
- phpMyAdmin: http://localhost:8081
- MySQL: `localhost:3306`, база `wordpress`, пользователь `wordpress`, пароль `wordpress`

Префикс таблиц: `milk_`.

## Что лежит в git

В репозитории код темы, плагины, ядро WordPress и Docker-окружение. Не коммитятся дамп базы, `wp-config.php`, загрузки `wp-content/uploads`, кэш, логи и бэкапы.


Ветка для верстки