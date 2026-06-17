FROM python:3.10-slim

WORKDIR /app

# Копируем requirements.txt и устанавливаем зависимости
COPY src/requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

# Копируем остальные исходники
COPY src/ /app/

# Открываем порт
EXPOSE 5000

# Запускаем приложение
CMD ["python", "app.py"]

