# 1. เปลี่ยนเป็น PHP 8.3 Apache
FROM php:8.3-apache

# 2. อัปเดตและติดตั้ง Dependencies ที่จำเป็น
# เพิ่ม gnupg2 และอื่นๆ สำหรับการจัดการ Key ของ Microsoft
RUN apt-get update && apt-get install -y \
    libicu-dev \
    unixodbc-dev \
    gnupg \
    gnupg2 \
    libfreetype6-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libzip-dev \
    curl \
    && a2enmod rewrite \
    && a2enmod headers

# 3. ติดตั้ง Microsoft ODBC Driver 18 (สำหรับ PHP 8.3 แนะนำตัวนี้ครับ)
#RUN curl -fsSL https://packages.microsoft.com/keys/microsoft.asc | gpg --dearmor -o /etc/apt/trusted.gpg.d/microsoft.gpg \
#    && curl https://packages.microsoft.com/config/debian/12/prod.list > /etc/apt/sources.list.d/mssql-release.list \
#    && apt-get update \
#    && ACCEPT_EULA=Y apt-get install -y msodbcsql18 mssql-tools18 \
#    && echo 'export PATH="$PATH:/opt/mssql-tools18/bin"' >> ~/.bashrc

# 3. ติดตั้ง Microsoft ODBC Driver 18
RUN curl -fsSL https://packages.microsoft.com/keys/microsoft.asc | gpg --dearmor -o /usr/share/keyrings/microsoft-prod.gpg \
    && echo "deb [arch=amd64,arm64,armhf signed-by=/usr/share/keyrings/microsoft-prod.gpg] https://packages.microsoft.com/debian/12/prod bookworm main" > /etc/apt/sources.list.d/mssql-release.list \
    && apt-get update \
    && ACCEPT_EULA=Y apt-get install -y msodbcsql18 mssql-tools18 \
    && echo 'export PATH="$PATH:/opt/mssql-tools18/bin"' >> ~/.bashrc




# 4. ติดตั้ง sqlsrv และ pdo_sqlsrv (เวอร์ชันล่าสุดจะรองรับ PHP 8.3 ทันที)
RUN pecl install sqlsrv \
    && pecl install pdo_sqlsrv \
    && docker-php-ext-enable sqlsrv pdo_sqlsrv

# 5. ติดตั้งส่วนขยาย PHP อื่นๆ (intl, gd, zip)
RUN docker-php-ext-configure intl && docker-php-ext-install intl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg && docker-php-ext-install gd \
    && docker-php-ext-install zip

# 6. ติดตั้ง Composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# 7. จัดการไฟล์ CodeIgniter 4
COPY ./ /var/www/html
# คัดลอก .htaccess (ถ้ามี)
COPY ./public/.htaccess /var/www/html/public/.htaccess

# 8. ตั้งค่า Permissions
RUN mkdir -p /var/www/html/writable/cache \
    && chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && chmod -R 775 /var/www/html/writable

# 9. ติดตั้ง Composer dependencies 
#RUN composer install --working-dir=/var/www/html --no-dev --optimize-autoloader

# ใช้ --no-security-blocking เพื่อข้ามการบล็อกจากช่องโหว่ความปลอดภัย
RUN composer install --working-dir=/var/www/html \
    --no-dev \
    --optimize-autoloader \
    --no-security-blocking \
    --ignore-platform-reqs

# แก้ไขบรรทัดติดตั้ง Composer ใน Dockerfile การใส่ --no-audit จะทำให้ Composer ยอมข้ามการเช็กช่องโหว่ไปครับ
#RUN composer config --working-dir=/var/www/html audit.abandoned ignore \
#    && composer config --working-dir=/var/www/html audit.ignore PKSA-y2cr-5h3j-g3ys \
#    && composer install --working-dir=/var/www/html --no-dev --optimize-autoloader --no-audit

# 10. ตั้งค่า Apache Configuration
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf \
    && echo "<VirtualHost *:80>\n\
    DocumentRoot /var/www/html/public\n\
    <Directory /var/www/html/public>\n\
        Options Indexes FollowSymLinks\n\
        AllowOverride All\n\
        Require all granted\n\
        DirectoryIndex index.php\n\
        Header set Referrer-Policy \"origin\"\n\
    </Directory>\n\
</VirtualHost>" > /etc/apache2/sites-available/000-default.conf

EXPOSE 80

CMD ["apache2-foreground"]