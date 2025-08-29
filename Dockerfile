FROM ubuntu/apache2
LABEL maintainer="prosenjit@itobuz.com"
RUN apt-get update
RUN a2enmod rewrite && a2enmod headers && a2enmod expires
RUN apt-get install -y ca-certificates
RUN apt-get install -y curl


# Php Stacks
RUN apt-get install -y software-properties-common
RUN add-apt-repository ppa:ondrej/php
RUN apt-get install -y php7.3 php7.3-cli php7.3-mysql php7.3-gd php7.3-imagick php7.3-recode php7.3-tidy php7.3-xmlrpc php7.3-common php7.3-curl php7.3-mbstring php7.3-xml php7.3-bcmath php7.3-bz2 php7.3-intl php7.3-json php7.3-readline php7.3-zip
RUN apt install -y libapache2-mod-php7.3

# WP CLI stacks
RUN curl -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
RUN php wp-cli.phar --info
RUN chmod +x wp-cli.phar
RUN mv wp-cli.phar /usr/local/bin/wp

# WOrdpress recemended stacks
RUN apt install zip unzip -y
# RUN apt install php-curl -y
# RUN apt install php-dom -y
# RUN apt-get install php-mbstring -y
# RUN apt-get install php-zip -y
RUN apt-get install -y mysql-client

# Default appache config
COPY ./000-default.conf /etc/apache2/sites-available/000-default.conf
COPY ./default-ssl.conf /etc/apache2/sites-available/default-ssl.conf


RUN apt install nano -y
RUN a2enmod ssl
RUN a2ensite default-ssl.conf

# Composer install
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

RUN apt install imagemagick  php-imagick -y
RUN apt-get install -y webp




# Enter in docker image
# docker exec -it dws-wp-wp-dev-1 /bin/bash 

# Install Latest Wordpress
# cd /var/www/html && wp core download --allow-root

# Import DB
# cd /var/www/html && wp db import db.sql --allow-root