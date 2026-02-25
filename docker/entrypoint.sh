#!/bin/bash

# Function to run composer install if vendor directory is missing
if [ ! -d "vendor" ]; then
    echo "Vendor directory not found. Running composer install..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

# Function to run npm install if node_modules directory is missing
if [ ! -d "node_modules" ]; then
    echo "node_modules directory not found. Running npm install..."
    npm install
fi

# Run npm build if manifest.json is missing (Vite build output)
if [ ! -f "public/build/manifest.json" ]; then
    echo "Build manifest not found. Running npm run build..."
    npm run build
fi

# Execute the main command (usually php-fpm)
exec "$@"
