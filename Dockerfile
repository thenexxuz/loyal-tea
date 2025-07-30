FROM ubuntu:latest

RUN install-php-extensions pdo_mysql

ENTRYPOINT ["top", "-b"]
