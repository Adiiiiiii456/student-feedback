
FROM php:8.4-fpm

# Install only Nginx
RUN apt-get update \
    && apt-get install -y --no-install-recommends nginx \
    && rm -rf /var/lib/apt/lists/* /var/cache/apt/archives/*

# Install only the MySQLi extension
RUN docker-php-ext-install mysqli

WORKDIR /var/www/html

COPY . .

# Configure Nginx and PHP-FPM
RUN rm -f /etc/nginx/sites-enabled/default \
    && printf '%s\n' \
    'server {' \
    '    listen PORT_PLACEHOLDER;' \
    '    server_name _;' \
    '    root /var/www/html;' \
    '    index index.php index.html;' \
    '    location / {' \
    '        try_files $uri $uri/ =404;' \
    '    }' \
    '    location ~ \.php$ {' \
    '        try_files $uri =404;' \
    '        include fastcgi_params;' \
    '        fastcgi_pass 127.0.0.1:9000;' \
    '        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;' \
    '    }' \
    '    location ~ /\. {' \
    '        deny all;' \
    '    }' \
    '}' \
    > /etc/nginx/conf.d/default.conf \
    && nginx -t

EXPOSE 3000

CMD ["sh", "-c", "sed \"s/PORT_PLACEHOLDER/${PORT:-3000}/\" /etc/nginx/conf.d/default.conf > /tmp/default.conf && cp /tmp/default.conf /etc/nginx/conf.d/default.conf && php-fpm -D && exec nginx -g 'daemon off;'"]
