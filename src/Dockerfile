 
# Chainguard PHP-FPM base
FROM cgr.dev/chainguard/php:latest-fpm

# Uygulamayı container içine kopyala
# (Proje yapına göre public/ vs ayarla)
WORKDIR /app
COPY ./src /app

# Güvenli varsayılan: nonroot ile çalıştır
# Chainguard imajlarında nonroot kullanıcı genelde mevcut olur.
#USER nonroot:nonroot

# PHP-FPM portu
EXPOSE 9000

# İmaj zaten php-fpm ile gelebildiği için çoğu zaman CMD yazmadan da çalışır.
# Ama açık olsun istersen:
CMD ["php-fpm", "-F"]
