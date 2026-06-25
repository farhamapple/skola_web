FROM laravelsail/php84-composer:latest

RUN docker-php-ext-install pdo_mysql

RUN curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y nodejs \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*
