FROM python:3.10-slim

WORKDIR /app

# Копируем requirements.txt и устанавливаем зависимости
COPY src/requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

RUN apt-get update \
    && apt-get install -y --no-install-recommends iputils-ping traceroute \
    && rm -rf /var/lib/apt/lists/*

COPY src/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh

# Копируем остальные исходники
COPY src/ /app/

RUN chown -R www-data:www-data /app

# entrypoint кратко от root пишет flag.txt, затем сбрасывает права и exec под www-data
ENTRYPOINT ["/entrypoint.sh"]
CMD ["python", "app.py"]

# Открываем порт
EXPOSE 5000
