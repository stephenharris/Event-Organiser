ARG PHP_VERSION=8.5
ARG WP_VERSION=7.1.3

FROM "php:${PHP_VERSION}-apache"

ARG PHP_VERSION=8.5
ARG WP_VERSION=7.1.3

# install the PHP extensions we need
RUN set -ex; \
	\
	savedAptMark="$(apt-mark showmanual)"; \
	\
	apt-get update; \
	apt-get install -y --no-install-recommends \
		libjpeg-dev \
		libpng-dev \
                less \
		wget \
	; \
	#docker-php-ext-configure gd --with-png-dir=/usr --with-jpeg-dir=/usr; \
	docker-php-ext-install gd mysqli; \
	\
# reset apt-mark's "manual" list so that "purge --auto-remove" will remove all build dependencies
	apt-mark auto '.*' > /dev/null; \
	[ -z "$savedAptMark" ] || apt-mark manual $savedAptMark; \
	apt-mark manual libjpeg-dev libpng-dev; \
	ldd "$(php -r 'echo ini_get("extension_dir");')"/*.so \
		| awk '/=>/ { print $3 }' \
		| sort -u \
		| xargs -r dpkg-query -S \
		| cut -d: -f1 \
		| sort -u \
		| xargs -rt apt-mark manual; \
	\
	apt-get purge -y --auto-remove -o APT::AutoRemove::RecommendsImportant=false; \
	rm -rf /var/lib/apt/lists/*

RUN apt-get update; \
	apt-get install -y --no-install-recommends \
		wget \
		subversion \
		zip \
		unzip \
	;
# set recommended PHP.ini settings
# see https://secure.php.net/manual/en/opcache.installation.php
RUN { \
		echo 'opcache.memory_consumption=128'; \
		echo 'opcache.interned_strings_buffer=8'; \
		echo 'opcache.max_accelerated_files=4000'; \
		echo 'opcache.revalidate_freq=2'; \
		echo 'opcache.fast_shutdown=1'; \
		echo 'opcache.enable_cli=1'; \
	} > /usr/local/etc/php/conf.d/opcache-recommended.ini

RUN a2enmod rewrite expires

VOLUME /var/www/html

# Add WP-CLI 
RUN curl -o /bin/wp https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar
RUN chmod +x /bin/wp

RUN set -ex; \
	curl -o wordpress.tar.gz -fSL "https://wordpress.org/wordpress-${WP_VERSION}.tar.gz"; \
# upstream tarballs include ./wordpress/ so this gives us /usr/src/wordpress
	tar -xzf wordpress.tar.gz -C /usr/src/; \
	rm wordpress.tar.gz; \
	chown -R www-data:www-data /usr/src/wordpress; \
	chown -R www-data:www-data /var/www/


# Add WP Test library
ENV WP_TESTS_DIR=/tmp/wordpress-tests-lib
ENV WP_CORE_DIR=/var/www/html/
RUN set -ex; \
	svn co --quiet https://develop.svn.wordpress.org/tags/${WP_VERSION}/tests/phpunit/includes/; \
	mv includes "${WP_TESTS_DIR}/";

COPY docker-entrypoint.sh /usr/local/bin/

RUN set -ex; \
	curl -o composer-setup.php -fSL https://getcomposer.org/installer; \
	expected_checksum="$(curl -fsSL https://composer.github.io/installer.sig)"; \
	actual_checksum="$(php -r "echo hash_file('sha384', 'composer-setup.php');")"; \
	if [ "$expected_checksum" != "$actual_checksum" ]; then echo 'Composer installer checksum verification failed' >&2; exit 1; fi; \
	php composer-setup.php --install-dir=/usr/local/bin --filename=composer; \
	rm composer-setup.php; \
	composer --version

ENTRYPOINT ["docker-entrypoint.sh"]
CMD ["apache2-foreground"]
