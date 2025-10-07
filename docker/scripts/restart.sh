#!/bin/bash

# Restart script for Docker containers
echo "Restarting IsbulNet Docker containers..."

# Stop containers
docker-compose down

# Start containers
docker-compose up -d

# Wait for services to be ready
echo "Waiting for services to be ready..."
sleep 10

# Check status
echo "Checking container status..."
docker-compose ps

echo "Application restarted successfully!"
