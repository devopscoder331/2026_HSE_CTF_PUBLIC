# 2026_HSE_CTF


### Задачки

| Таска          | Уровень | Мапинг портов  | Приклад | Уязвимость          | CTFd                          | Райтап                               |
| -------------- | ------- | -------------  | ------- | --------------------|-------------------------------| -------------------------------------|
| vse-ctf-task1  | Легкий  | 3001 <=> 80    | Python  | Command Injection   | [CTFd](hse-ctf-task1/CTFd.md) |  [WRITEUP](hse-ctf-task1/WRITEUP.md) |
| vse-ctf-task2  | Легкий  | 3002 <=> 80    | PHP     | PHP Injection       | [CTFd](hse-ctf-task2/CTFd.md) |  [WRITEUP](hse-ctf-task2/WRITEUP.md) |
| vse-ctf-task3  | Средний | 3003 <=> 5000  | Python  | IDOR + XSS          | [CTFd](hse-ctf-task3/CTFd.md) |  [WRITEUP](hse-ctf-task3/WRITEUP.md) |



### Как запустить таску

Все сорцы, docker и compose файлы в репозитории. Для запуска таски локально можно выполнить команду:

```
$ cd 2026_HSE_CTF_PUBLIC/hse-ctf-task1

$ docker compose -f compose/docker-compose.yml up

[+] Building 0.2s (16/16) FINISHED                                                                                   
< SKIP >                                                        0.0s
 => resolving provenance for metadata file                                                                      0.0s
[+] up 3/3
 ✔ Image compose-app           Built                                                                            0.2s 
 ✔ Network compose_default     Created                                                                          0.0s 
 ✔ Container hse-ctf-task1-app Created                                                                          0.2s 

Attaching to hse-ctf-task1-app
hse-ctf-task1-app  |  * Serving Flask app 'app'
hse-ctf-task1-app  |  * Debug mode: off
hse-ctf-task1-app  | WARNING: This is a development server. Do not use it in a production deployment. Use a production WSGI server instead.
hse-ctf-task1-app  |  * Running on all addresses (0.0.0.0)
hse-ctf-task1-app  |  * Running on http://127.0.0.1:5000
hse-ctf-task1-app  |  * Running on http://172.18.0.2:5000
hse-ctf-task1-app  | Press CTRL+C to quit
hse-ctf-task1-app  | 127.0.0.1 - - [17/Jun/2026 14:05:30] "GET / HTTP/1.1" 200 -

```

Остановить контейнер:

```
$ docker compose -f compose/docker-compose.yml down -v

[+] down 1/2
 ✔ Container hse-ctf-task1-app Removed                                                                          0.0s 
 ⠸ Network compose_default     Removing   
```