FROM dunglas/frankenphp:1-php8.5-alpine@sha256:8870212ca8490c94509d5410f6bd7414298234b515b13d5bf68eb0f09a742414

RUN setcap -r /usr/local/bin/frankenphp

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
