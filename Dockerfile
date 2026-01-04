FROM php:8.5-cli-alpine

# Install system dependencies
RUN apk add --no-cache \
    git \
    unzip

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /app

# Default command
CMD ["sh"]
