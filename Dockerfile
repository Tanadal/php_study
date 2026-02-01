# ベースにするイメージ
FROM php:8.2-cli

# Xdebugのインストール
RUN pecl install xdebug && docker-php-ext-enable xdebug

# Xdebugの設定（直接書き込む）
RUN echo "xdebug.mode=debug" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && echo "xdebug.client_host=host.docker.internal" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && echo "xdebug.client_port=9003" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini \
    && echo "xdebug.start_with_request=yes" >> /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini


# Git をインストール
RUN apt-get update && apt-get install -y git

# 作業ディレクトリの設定
WORKDIR /app