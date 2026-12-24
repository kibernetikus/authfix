# Azuriom Password & Username Plugin

[English](#english) | [Русский](#russian)

---

<a id="english"></a>

## English

A simple plugin for [Azuriom CMS](https://azuriom.com/) that adds three configurable security and compatibility features:

- **Configurable minimum password length**
- **Dashed offline UUIDs for the launcher**
- **Case-insensitive username uniqueness**

### Features

- Enforce a minimum password length (configurable in the admin panel)
- Generate dashed offline UUIDs (`xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx`) for the launcher when enabled
- Prevent username collisions regardless of letter case when enabled (e.g. `Steve` and `steve` are treated as the same username)

### Requirements

- Azuriom CMS (compatible version: v1.2.14)

### Installation

1. Download the latest release (v1.2.14) from the [Releases](../../releases) page.
2. Upload the plugin archive via the Azuriom admin panel (**Extensions → Install**), or extract it into the `plugins/` directory.
3. Enable the plugin in the admin panel.
4. Configure the options as needed.

### Configuration

After enabling the plugin, open its settings in the Azuriom admin panel:

| Option | Description | Default |
|---|---|---|
| Minimum password length | Minimum number of characters required for user passwords | _e.g. 8_ |
| Dashed offline UUIDs | Use dashed UUID format for offline-mode launcher compatibility | Disabled |
| Case-insensitive usernames | Treat usernames as case-insensitive for uniqueness checks | Enabled |

> **Warning:** enabling dashed offline UUIDs converts existing 32-character `game_id` values to the dashed format. Disabling the option does not convert them back.

Enabling the plugin no longer migrates UUIDs automatically; the conversion only runs when the dashed UUID option is switched on in the plugin settings.

### Usage

No additional steps are required. Once configured, the plugin applies its rules automatically during registration and authentication.

### License

This project is licensed under the **MIT License**. See the [LICENSE](LICENSE) file for details.

---

<a id="russian"></a>

## Русский

Простой плагин для [Azuriom CMS](https://azuriom.com/), добавляющий три настраиваемые функции безопасности и совместимости:

- **Настраиваемая минимальная длина пароля**
- **UUID офлайн-режима с дефисами для лаунчера**
- **Регистронезависимая уникальность имён пользователей**

### Возможности

- Принудительная минимальная длина пароля (настраивается в админ-панели)
- Генерация UUID офлайн-режима с дефисами (`xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx`) для лаунчера при включённой функции
- Предотвращение коллизий имён пользователей независимо от регистра при включённой функции (например, `Steve` и `steve` считаются одним именем)

### Требования

- Azuriom CMS (совместимая версия: v1.2.14)

### Установка

1. Скачайте последний релиз (v1.2.14) со страницы [Releases](../../releases).
2. Загрузите архив плагина через админ-панель Azuriom (**Extensions → Install**) или распакуйте его в директорию `plugins/`.
3. Включите плагин в админ-панели.
4. Настройте параметры по необходимости.

### Настройка

После включения плагина откройте его настройки в админ-панели Azuriom:

| Параметр | Описание | По умолчанию |
|---|---|---|
| Минимальная длина пароля | Минимальное количество символов для пароля пользователя | _напр. 8_ |
| UUID с дефисами | Использовать формат UUID с дефисами для совместимости с офлайн-лаунчером | Выключено |
| Регистронезависимые имена | Считать имена пользователей регистронезависимыми при проверке уникальности | Включено |

> **Внимание:** включение UUID с дефисами преобразует существующие 32-символьные значения `game_id` в формат с дефисами. Отключение функции не возвращает UUID к прежнему формату.

При включении плагина миграция UUID больше не выполняется автоматически; преобразование запускается только при включении переключателя UUID с дефисами в настройках плагина.

### Использование

Дополнительных действий не требуется. После настройки плагин автоматически применяет свои правила при регистрации и аутентификации.

### Лицензия

Проект распространяется под лицензией **MIT**. Подробности см. в файле [LICENSE](LICENSE).