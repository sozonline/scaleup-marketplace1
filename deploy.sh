#!/bin/bash

# Скрипт для быстрой загрузки проекта в GitHub
# Использование: ./deploy.sh "Описание коммита"

echo "🚀 Начало загрузки проекта в GitHub..."

# Проверка наличия Git
if ! command -v git &> /dev/null; then
    echo "❌ Git не установлен. Установите Git и попробуйте снова."
    exit 1
fi

# Проверка наличия .git директории
if [ ! -d ".git" ]; then
    echo "📦 Инициализация Git репозитория..."
    git init
fi

# Добавление всех файлов
echo "📝 Добавление файлов..."
git add .

# Коммит
COMMIT_MESSAGE=${1:-"Update project files"}
echo "💾 Создание коммита: $COMMIT_MESSAGE"
git commit -m "$COMMIT_MESSAGE"

# Проверка наличия удаленного репозитория
if ! git remote | grep -q "^origin$"; then
    echo "⚠️  Удаленный репозиторий не настроен."
    echo "Выполните команду:"
    echo "git remote add origin https://github.com/YOUR_USERNAME/scaleup-marketplace.git"
    echo "или"
    echo "git remote add origin git@github.com:YOUR_USERNAME/scaleup-marketplace.git"
    exit 1
fi

# Отправка в GitHub
echo "⬆️  Отправка в GitHub..."
BRANCH=$(git branch --show-current)
git push -u origin $BRANCH

echo "✅ Проект успешно загружен в GitHub!"

