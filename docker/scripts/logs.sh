#!/bin/bash

# Logs script for Docker containers
echo "Viewing IsbulNet Docker container logs..."

# Check if service name is provided
if [ $# -eq 0 ]; then
    echo "Usage: $0 [service_name]"
    echo "Available services: app, nginx, mysql, phpmyadmin, redis"
    echo "Or run without arguments to see all logs"
    echo ""
    echo "Showing all logs (press Ctrl+C to exit):"
    docker-compose logs -f
else
    SERVICE=$1
    echo "Showing logs for service: $SERVICE"
    docker-compose logs -f $SERVICE
fi
