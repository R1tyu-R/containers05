# Лабораторная работа №5: Запуск сайта в контейнере

## Цель работы ; 

Освоить создание Docker-образа для поднятия  веб сайта с использованием Apache, PHP и MariaDB. В ходе выполнения мы учимся настраивать конфигурационные файлы, подключать тома для хранения данных и организовывать запуск нескольких сервисов внутри контейнера. 

## Ход работы

### Извлечение конфигурационных файлов apache2, php, mariadb из контейнера

Создаем папку `lab05` в которой создаем папку `files` со следующим содержимым : 
- папку files/apache2 - для файлов конфигурации apache2;

- папку files/php - для файлов конфигурации php;
- папку files/mariadb - для файлов конфигурации mariadb.

Создаем докерфайл со следующим содержимым

```Dockerfile
FROM debian:latest

RUN apt-get update && \
    apt-get install -y apache2 php libapache2-mod-php php-mysql mariadb-server && \
    apt-get clean
```

где :      
- `FROM debian:latest` - базовый образ 
- `RUN apt-get update && \
    apt-get install -y apache2 php libapache2-mod-php php-mysql mariadb-server && \
    apt-get clean` - команда выполняется во время сборки образа , обновляет список пакетов, далее устанавливает пакеты 
    * apache2
    * php
    * libapache2-mod-php
    * php-mysql
    * mariadb-server

Строим образ контейнера с именем apache2-php-mariadb.

`docker image build -t apache2-php-mariadb .`

!["строим образ"](/img/Screenshot_1.png)

Создаем контейнер apache2-php-mariadb из образа apache2-php-mariadb и запускаем его в фоновом режиме с командой запуска bash.

`docker container run -d --name apache2-php-mariadb apache2-php-mariadb `

Проверяем :

!["строим образ"](/img/Screenshot_2.png)

Копируем из контейнера файлы конфигурации apache2, php, mariadb в папку files/ на компьютере. Для этого, в контексте проекта, выполняем команды:

```bash
docker cp apache2-php-mariadb:/etc/apache2/sites-available/000-default.conf files/apache2/
docker cp apache2-php-mariadb:/etc/apache2/apache2.conf files/apache2/
docker cp apache2-php-mariadb:/etc/php/8.2/apache2/php.ini files/php/
docker cp apache2-php-mariadb:/etc/mysql/mariadb.conf.d/50-server.cnf files/mariadb/
```
После чего , видим что все, кроме конфигурации пхп скопировалось в дирректорию.

Ошибка:

![](/img/Screenshot_5.png)
Видим, что версии не совпадают, мы пытаемся получить конфигурацию php  8.2.
Получаем нашу фактическую версию 
Изменяем Dockerfile, добавляем следующую строку :

`CMD ["bash", "-c", "php -v "]`

и получаем версию нашего php в логах

![](/img/Screenshot_3.png)
После чего переписываем нашу команду и с успехом копируем конфигурационный файл.

` docker cp apache2-php-mariadb:/etc/php/8.4/apache2/php.ini files/php/`

![](/img/Screenshot_6.png)

Останавливаем и удаляем контейнер `apache2-php-mariadb`


### Настройка конфигурационных файлов. Конфигурационный файл apache2

Открываем файл files/apache2/000-default.conf заменяем строку `#ServerName www.example.com` на `ServerName localhost`.

В строке  `ServerAdmin webmaster@localhost` заменяем адрес на свой `borisidasa@gmail.com`

После строки DocumentRoot /var/www/html добавляем :  
`DirectoryIndex index.php index.html`
Указывает, какой файл в директории считать главным

В файле files/apache2/apache2.conf добавьте следующую строку: `ServerName localhost`

### Конфигурационный файл php

Открываем файл files/php/php.ini, ищем строку `;error_log = php_errors.log` и заменяем её на `error_log = /var/log/php_errors.log`. Мы включаем логирование ошибок в файл php_errors.log, что бы в случае чего, могли посмотреть логи. 

Находим в файле некоторые параметры и меняем их на следующие значения: 
- memory_limit = 128M
- upload_max_filesize = 128M
- post_max_size = 128M
- max_execution_time = 120


### Конфигурационный файл mariadb

В конфигурационном файле mariadb отменяем комментарий `#log_error = /var/log/mysql/error.log` , дабы логи ошибок так же записывались в отдельный файл.


### Создание скрипта запуска

Скрипт необходим для того, что бы мы могли запускать несколько процессов одновременно, в то время как обычно, внутри контейнера мы можем запускать лишь 1 процесс. 

```
[supervisord]
nodaemon=true
logfile=/dev/null
user=root
```
где : 
- `nodaemon=true` (запрет на уход в фоновый режим)
- `logfile=/dev/null` (отключаем логирование файла супервизор)
- `user=root` (настраиваем под каким пользователем работает супервизор)

Настраиваем поведение apache2

```
[program:apache2]
command=/usr/sbin/apache2ctl -D FOREGROUND
autostart=true
autorestart=true
startretries=3
stderr_logfile=/proc/self/fd/2
user=root
```

где: 

- `command=/usr/sbin/apache2ctl -D FOREGROUND` - заставляет апаче не уходить в фоновый режим
- `autostart=true` - запуск программы автоматически, как только запустится супервизор 
- `autorestart=true` - автоперезапуск при падении 
- `startretries=3` - сколько раз попробовать запустить апаче, если не получается сделать это с первого раза
- `stderr_logfile=/proc/self/fd/2` - указываем, куда выводить ошибки
- `user=root` (настраиваем под каким пользователем работает апаче)

Настройка mariadb

```
[program:mariadb]
command=/usr/sbin/mariadbd --user=mysql
autostart=true
autorestart=true
startretries=3
stderr_logfile=/proc/self/fd/2
user=mysql
```

где : 

- `command=/usr/sbin/mariadbd --user=mysql` ( запускаем серверр не от имени root, а от musql)
- `autostart=true` ( запуск программы автоматически, как только запустится супервизор )
- `autorestart=true` ( автоперезапуск при падении )
- `startretries=3` (сколько раз попробовать запустить апаче, если не получается сделать это с первого раза)
- `stderr_logfile=/proc/self/fd/2` (указываем, куда выводить ошибки)
- `user=mysql`  (настраиваем под каким пользователем работает бд)

### Создание Dockerfile

После инструкции from добавляем монтирование томов 
```Dockerfile
VOLUME /var/lib/mysql
VOLUME /var/log
```

Указываем куда сохранять данные из бд а так же логи. 
После чего скачиваем в контейнер вордперсс
`ADD https://wordpress.org/latest.tar.gz /var/www/html/`

После чего заменяем конфигурационные файлы внутри контейнера на те, что мы настраивали ранее 
```Dockerfile
COPY files/apache2/000-default.conf /etc/apache2/sites-available/000-default.conf
COPY files/apache2/apache2.conf /etc/apache2/apache2.conf

COPY files/php/php.ini /etc/php/8.4/apache2/php.ini
COPY files/mariadb/50-server.cnf /etc/mysql/mariadb.conf.d/50-server.cnf

COPY files/supervisor/supervisord.conf /etc/supervisor/supervisord.conf
```

Для  функционирования mariadb Создаем папку /var/run/mysqld
`RUN mkdir /var/run/mysqld && chown mysql:mysql /var/run/mysqld`

Добавляем команду запуска супервизора 
`CMD ["/usr/bin/supervisord", "-n", "-c", "/etc/supervisor/conf.d/supervisord.conf"]`

Собираем контейнер и проверяем его на наличие сайта Wordperss и изменения конфигурационного файла apache2

![](/img/Screenshot_7.png)

![](/img/Screenshot_8.png)

### Создание базы данных и пользователя

![](/img/Screenshot_9.png)

### Создание файла конфигурации WordPress

Перед тем, как подключаться к бд, проверим наличие пользователя woldrpess.
Используем команды : 
```bash
docker exec -it apache2-php-mariadb bash   
mysql
SELECT User, Host FROM mysql.user;
```
Видим что user wordpressa есть, далее подключаемся к бд.
![](/img/Screenshot_12.png)

![](/img/Screenshot_11.png)

Получаем конфигурационный файл, копируем его в files/wp-config.php

![](/img/Screenshot_13.png)

После чего, пересобираем образ и заново запускаем контейнер, перед этим удалив старый. 

![](/img/Screenshot_14.png)


### Ответы на вопросы

- Какие файлы конфигурации были изменены?
    - 000-default.conf
    - php.ini
    - wp-config.php
- За что отвечает инструкция DirectoryIndex в файле конфигурации apache2? 
    - Отвечает за то, какой файл открывать, когда пользователь заходит на сайт.
- Зачем нужен файл wp-config.php?
    - Это главный конфигурационный файл 
- За что отвечает параметр post_max_size в файле конфигурации php?
    - максимальный размер данных, отправляемых через post-запрос
- Укажите, на ваш взгляд, какие недостатки есть в созданном образе контейнера?
    - Сложно и долго.