#!/bin/sh
set -e

# Флаг в корне ФС контейнера (не под /var/www/html).
FLAG_FILE=/flag.txt

# Если задан FLAG — перезаписываем файл (compose или docker run -e).
# Если нет — остаётся содержимое из образа (COPY src/flag.txt при сборке).
if [ -n "$FLAG" ]; then
  printf '%s\n' "$FLAG" > "$FLAG_FILE"
  chmod 0644 "$FLAG_FILE"
  unset FLAG
fi

exec "$@"
