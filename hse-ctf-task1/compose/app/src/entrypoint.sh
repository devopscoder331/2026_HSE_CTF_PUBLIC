#!/bin/sh
set -e

FLAG_FILE=/app/flag.txt

# Если задан FLAG — перезаписываем /app/flag.txt (compose или docker run -e).
# Если нет — остаётся flag.txt из образа (COPY при сборке).
if [ -n "$FLAG" ]; then
  printf '%s\n' "$FLAG" > "$FLAG_FILE"
fi

chown www-data:www-data "$FLAG_FILE"
chmod 0644 "$FLAG_FILE"

# Приложение только под www-data (PID 1 после exec — не root)
exec setpriv --reuid www-data --regid www-data --clear-groups -- "$@"
