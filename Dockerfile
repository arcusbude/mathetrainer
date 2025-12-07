FROM php:8.2-apache
MAINTAINER "Robert Bude (rupat@rupat.de)"
WORKDIR /root

# support packages for development
#RUN apt-get update \
#    && apt-get install nmap moreutils vim mc tcpdump telnet iptables net-tools iputils-ping mariadb-client pigz git graphicsmagick-imagemagick-compat unixodbc unixodbc-dev gnupg -y \
#    && rm -rf /var/lib/apt/lists/*

# locale richtig setzen
#RUN apt-get update && apt-get install -y locales && rm -rf /var/lib/apt/lists/* && locale-gen de_DE.UTF-8 && localedef -i de_DE -c -f UTF-8 -A /usr/share/locale/locale.alias de_DE.UTF-8
#ENV LANG de_DE.UTF-8
#ENV LANGUAGE de_DE.UTF-8
#ENV LC_ALL de_DE.UTF-8
#
## php-extension xdebug
#RUN pecl channel-update pecl.php.net && yes | pecl install xdebug-3.1.5 \
#    && echo "zend_extension=$(find /usr/local/lib/php/extensions/ -name xdebug.so)" > /usr/local/etc/php/conf.d/xdebug.ini
#
## php extension mysqli
#RUN docker-php-ext-install mysqli && docker-php-ext-install pdo_mysql && a2enmod headers
#
## php extension zip
#RUN apt-get update \
#    && apt-get install -y libzip-dev zip \
#    && rm -rf /var/lib/apt/lists/* \
#    && docker-php-ext-configure zip \
#    && docker-php-ext-install zip
#
## php extension ldap
#RUN apt-get update \
#    && apt-get install libldap2-dev -y \
#    && rm -rf /var/lib/apt/lists/* \
#    && docker-php-ext-configure ldap --with-libdir=lib/x86_64-linux-gnu/ \
#    && docker-php-ext-install ldap
#
## gd extension
#RUN apt-get update && apt-get install -y \
#        libfreetype6-dev \
#        libjpeg62-turbo-dev \
#        libpng-dev \
#    && docker-php-ext-configure gd --with-freetype --with-jpeg \
#    && docker-php-ext-install gd
#
## MSSQL: Add Microsoft repository and install ODBC drivers
#RUN curl https://packages.microsoft.com/keys/microsoft.asc | apt-key add - \
#    && curl https://packages.microsoft.com/config/debian/10/prod.list | tee /etc/apt/sources.list.d/mssql-release.list \
#    && apt-get update \
#    && ACCEPT_EULA=Y apt-get install -y msodbcsql17 \
#    && ACCEPT_EULA=Y apt-get install -y mssql-tools \
#    && echo 'export PATH="$PATH:/opt/mssql-tools/bin"' >> ~/.bashrc \
#    && apt-get install -y unixodbc-dev
#
## MSSQL: Install PHP extensions for SQL Server (sqlsrv and pdo_sqlsrv) for PHP 7.4
#RUN pecl install sqlsrv-5.9.0 pdo_sqlsrv-5.9.0 \
#    && docker-php-ext-enable sqlsrv pdo_sqlsrv

COPY entrypoint.sh /usr/local/bin/entrypoint.sh

# composer
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer \
    && composer -V \
    && composer selfupdate \
    && composer -V

RUN apt-get update && apt-get install -y \
    zip \
    unzip \
    git \
    && rm -rf /var/lib/apt/lists/*

## firewall
#RUN printf "#!/bin/sh\nexit 0" > /usr/sbin/policy-rc.d \
#    && apt-get update \
#    && apt-get install ulogd2 -y \
#    && rm -rf /var/lib/apt/lists/*
#
## Anwendungen die per systemcalls aus php im WebISE genutzt werden
#RUN apt-get update \
#    && apt-get -y install cron rsync texlive-latex-base texlive-latex-recommended texlive-fonts-recommended texlive-lang-german texlive-latex-extra enscript ghostscript \
#    && rm -rf /var/lib/apt/lists/*

# Apache im Vordergrund laufen lassen
CMD /usr/local/bin/entrypoint.sh