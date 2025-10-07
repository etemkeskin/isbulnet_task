#!/bin/bash

# Stop script for Docker containers
echo "Stopping IsbulNet Docker containers..."

# Stop and remove containers
docker-compose down

# Optional: Remove volumes (uncomment if you want to reset database)
# docker-compose down -v

# Optional: Remove images (uncomment if you want to rebuild)
# docker-compose down --rmi all

echo "All containers stopped successfully."
