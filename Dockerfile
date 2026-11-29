FROM php:8.2-apache

# Instalar extensión PDO MySQL para conexión a base de datos
RUN docker-php-ext-install pdo pdo_mysql

# Habilitar mod_rewrite de Apache
RUN a2enmod rewrite

# Copiar el código fuente al directorio raíz del servidor web
COPY . /var/www/html/

# Asignar permisos adecuados
RUN chown -R www-data:www-data /var/www/html

EXPOSE 80
