FROM dunglas/frankenphp:1-php8.5-alpine@sha256:3db26f7b7f3de56365789f71444c63d6d8b334f22bf20cde3e1db7db486c3d88

RUN apk upgrade --no-cache busybox busybox-binsh ssl_client \
    && php -r 'exit(PHP_VERSION_ID >= 80514 ? 0 : 1);' \
    && setcap -r /usr/local/bin/frankenphp

ENV XDG_CONFIG_HOME=/tmp/frankenphp/config \
    XDG_DATA_HOME=/tmp/frankenphp/data

COPY Caddyfile /etc/frankenphp/Caddyfile
COPY src/ /app/

WORKDIR /app
USER 10001:10001
EXPOSE 8080

HEALTHCHECK --interval=15s --timeout=3s --start-period=5s \
    CMD wget -qO /dev/null http://127.0.0.1:8080/healthz || exit 1

ENTRYPOINT ["/usr/local/bin/frankenphp"]
CMD ["run", "--config", "/etc/frankenphp/Caddyfile", "--adapter", "caddyfile"]
