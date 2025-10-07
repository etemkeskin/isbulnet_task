#!/bin/bash

# Start script for Docker containers
echo "Starting IsbulNet Docker containers..."

# Copy environment file if it doesn't exist
if [ ! -f .env ]; then
    echo "Creating .env file from example..."
    cp docker/environment.example .env
fi

# Create necessary directories
mkdir -p docker/nginx/ssl
mkdir -p logs/nginx
mkdir -p logs/php
mkdir -p uploads

# Set proper permissions
chmod -R 755 docker/
chmod -R 755 uploads/

# Start containers
docker-compose up -d

# Wait for MySQL to be ready
echo "Waiting for MySQL to be ready..."
sleep 10

# Check if containers are running
echo "Checking container status..."
docker-compose ps

echo "Application is starting up..."
echo "Web server: http://localhost"
echo "PHPMyAdmin: http://localhost:8080"
echo ""
echo "To view logs: docker-compose logs -f"
echo "To stop: docker-compose down"
