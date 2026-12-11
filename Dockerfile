
FROM php:8.4-fpm

# Install Nginx
RUN apt-get update \
    && apt-get install -y --no-install-recommends nginx \
    && rm -rf /var/lib/apt/lists/* /var/cache/apt/archives/*

# Install MySQLi
RUN docker-php-ext-install mysqli

WORKDIR /var/www/html

COPY . .

# Configure Nginx
RUN rm -f /etc/nginx/sites-enabled/default \
    && printf '%s\n' \
    'server {' \
    '    listen 3000;' \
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

CMD ["sh", "-c", "PORT=${PORT:-3000}; sed -i \"s/listen 3000;/listen ${PORT};/\" /etc/nginx/conf.d/default.conf && nginx -t && php-fpm -D && exec nginx -g 'daemon off;'"]
