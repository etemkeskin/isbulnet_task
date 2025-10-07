#!/bin/bash

# Shell access script for Docker containers
echo "Accessing shell for IsbulNet Docker containers..."

# Check if service name is provided
if [ $# -eq 0 ]; then
    echo "Usage: $0 [service_name]"
    echo "Available services: app, nginx, mysql, phpmyadmin, redis"
    echo "Default: app (PHP container)"
    SERVICE="app"
else
    SERVICE=$1
fi

echo "Accessing shell for service: $SERVICE"

# Access shell based on service
case $SERVICE in
    "app")
        echo "Accessing PHP application container..."
        docker-compose exec app bash
        ;;
    "mysql")
        echo "Accessing MySQL container..."
        docker-compose exec mysql mysql -u root -p
        ;;
    "nginx")
        echo "Accessing Nginx container..."
        docker-compose exec nginx sh
        ;;
    "phpmyadmin")
        echo "Accessing PHPMyAdmin container..."
        docker-compose exec phpmyadmin sh
        ;;
    "redis")
        echo "Accessing Redis container..."
        docker-compose exec redis redis-cli
        ;;
    *)
        echo "Unknown service: $SERVICE"
        echo "Available services: app, nginx, mysql, phpmyadmin, redis"
        exit 1
        ;;
esac
