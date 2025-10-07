# Docker Setup for IsbulNet

This project is containerized using Docker and Docker Compose for easy development and deployment.

## Architecture

The Docker setup includes:

- **PHP 8.2 FPM**: Application server
- **Nginx**: Web server and reverse proxy
- **MySQL 8.0**: Database server
- **Redis**: Caching and session storage
- **PHPMyAdmin**: Database management interface

## Prerequisites

- Docker Engine 20.10+
- Docker Compose 2.0+

## Quick Start

### 1. Clone and Setup

```bash
# Clone the repository
git clone <repository-url>
cd isbulnet

# Make scripts executable
chmod +x docker/scripts/*.sh

# Start the application
./docker/scripts/start.sh
```

### 2. Access the Application

- **Web Application**: http://localhost
- **PHPMyAdmin**: http://localhost:8080
- **Database**: localhost:3306

### 3. Default Credentials

- **MySQL Root**: root / rootpassword
- **MySQL User**: isbulnet_user / isbulnet_password
- **Database**: isbulnet

## Docker Services

### Application Container (app)
- **Image**: Custom PHP 8.2 FPM
- **Port**: 9000 (internal)
- **Features**: 
  - PHP 8.2 with FPM
  - Composer for dependency management
  - PDO MySQL extension
  - GD extension for image processing
  - OPcache for performance

### Web Server (nginx)
- **Image**: nginx:alpine
- **Ports**: 80 (HTTP), 443 (HTTPS)
- **Features**:
  - Reverse proxy to PHP-FPM
  - Static file serving
  - Gzip compression
  - Security headers
  - SSL support (configurable)

### Database (mysql)
- **Image**: mysql:8.0
- **Port**: 3306
- **Features**:
  - MySQL 8.0 with native authentication
  - Persistent data storage
  - Initialization scripts
  - Optimized configuration

### Cache (redis)
- **Image**: redis:7-alpine
- **Port**: 6379
- **Features**:
  - Session storage
  - Application caching
  - Persistent data storage

### Database Admin (phpmyadmin)
- **Image**: phpmyadmin/phpmyadmin
- **Port**: 8080
- **Features**:
  - Web-based MySQL administration
  - Pre-configured connection to MySQL

## Configuration Files

### Environment Configuration

Copy and customize the environment file:

```bash
cp docker/environment.example .env
```

Key configuration options:

```env
# Database
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=isbulnet
DB_USERNAME=isbulnet_user
DB_PASSWORD=isbulnet_password

# Cache
REDIS_HOST=redis
REDIS_PORT=6379

# Application
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost
```

### PHP Configuration

PHP settings are configured in `docker/php/local.ini`:

- Memory limit: 512M
- Max execution time: 300s
- File upload: 100M
- OPcache enabled
- Session storage in Redis

### Nginx Configuration

Web server configuration in `docker/nginx/default.conf`:

- PHP-FPM proxy
- Static file caching
- Security headers
- Gzip compression
- SSL support (commented)

## Docker Commands

### Using Scripts

```bash
# Start all services
./docker/scripts/start.sh

# Stop all services
./docker/scripts/stop.sh

# Restart all services
./docker/scripts/restart.sh

# View logs
./docker/scripts/logs.sh [service_name]

# Access shell
./docker/scripts/shell.sh [service_name]
```

### Using Docker Compose

```bash
# Start services
docker-compose up -d

# Stop services
docker-compose down

# View logs
docker-compose logs -f [service_name]

# Execute commands
docker-compose exec app php -v
docker-compose exec mysql mysql -u root -p

# Rebuild services
docker-compose build
docker-compose up -d --force-recreate
```

## Development Workflow

### 1. Initial Setup

```bash
# Start containers
./docker/scripts/start.sh

# Install dependencies (if needed)
docker-compose exec app composer install

# Run database migrations (if any)
docker-compose exec app php migrate.php
```

### 2. Development

```bash
# View application logs
./docker/scripts/logs.sh app

# Access application shell
./docker/scripts/shell.sh app

# Access database
./docker/scripts/shell.sh mysql
```

### 3. Testing

```bash
# Run tests in container
docker-compose exec app php tests/run.php

# Access PHPMyAdmin
open http://localhost:8080
```

## File Structure

```
├── Dockerfile                 # PHP application container
├── docker-compose.yml        # Service orchestration
├── docker/
│   ├── nginx/
│   │   └── default.conf      # Nginx configuration
│   ├── php/
│   │   └── local.ini         # PHP configuration
│   ├── mysql/
│   │   └── init/
│   │       └── 01-init.sql   # Database initialization
│   ├── scripts/              # Utility scripts
│   │   ├── start.sh
│   │   ├── stop.sh
│   │   ├── restart.sh
│   │   ├── logs.sh
│   │   └── shell.sh
│   └── environment.example   # Environment template
└── .env                      # Environment configuration
```

## Database Schema

The application includes a complete database schema with:

- **Users**: User management
- **Categories**: Product categories
- **Products**: Product catalog
- **Orders**: Order management
- **Order Items**: Order-product relationships
- **User Profiles**: User profile data
- **Posts**: Blog/content posts
- **Comments**: Post comments

Sample data is automatically inserted on first run.

## Security Considerations

### Production Deployment

1. **Change default passwords**:
   ```bash
   # Update .env file
   DB_PASSWORD=strong_password_here
   MYSQL_ROOT_PASSWORD=strong_root_password
   ```

2. **Enable SSL**:
   - Uncomment SSL configuration in `docker/nginx/default.conf`
   - Add SSL certificates to `docker/nginx/ssl/`

3. **Disable debug mode**:
   ```env
   APP_DEBUG=false
   APP_ENV=production
   ```

4. **Use secrets management**:
   - Use Docker secrets for sensitive data
   - Consider external configuration management

### Security Features

- Security headers in Nginx
- File access restrictions
- Database connection security
- Session security with Redis
- Input validation and sanitization

## Troubleshooting

### Common Issues

1. **Port conflicts**:
   ```bash
   # Check port usage
   netstat -tulpn | grep :80
   
   # Change ports in docker-compose.yml
   ports:
     - "8080:80"  # Change to different port
   ```

2. **Permission issues**:
   ```bash
   # Fix file permissions
   sudo chown -R $USER:$USER .
   chmod -R 755 docker/
   ```

3. **Database connection issues**:
   ```bash
   # Check MySQL status
   docker-compose exec mysql mysql -u root -p -e "SHOW DATABASES;"
   
   # Reset database
   docker-compose down -v
   docker-compose up -d
   ```

4. **Container won't start**:
   ```bash
   # Check logs
   docker-compose logs app
   
   # Rebuild container
   docker-compose build app
   docker-compose up -d
   ```

### Performance Optimization

1. **Enable OPcache**:
   - Already configured in `docker/php/local.ini`

2. **Use Redis caching**:
   - Configure application to use Redis for caching

3. **Optimize Nginx**:
   - Enable gzip compression (already configured)
   - Configure static file caching

4. **Database optimization**:
   - Add proper indexes
   - Optimize queries
   - Use connection pooling

## Monitoring and Logging

### Log Locations

- **Application logs**: `logs/php/`
- **Web server logs**: `logs/nginx/`
- **Container logs**: `docker-compose logs`

### Monitoring Commands

```bash
# View all logs
docker-compose logs -f

# View specific service logs
docker-compose logs -f app

# Check container status
docker-compose ps

# Check resource usage
docker stats
```

## Backup and Restore

### Database Backup

```bash
# Backup database
docker-compose exec mysql mysqldump -u root -p isbulnet > backup.sql

# Restore database
docker-compose exec -T mysql mysql -u root -p isbulnet < backup.sql
```

### Volume Backup

```bash
# Backup volumes
docker run --rm -v isbulnet_mysql_data:/data -v $(pwd):/backup alpine tar czf /backup/mysql_backup.tar.gz /data
```

## Scaling

### Horizontal Scaling

```yaml
# In docker-compose.yml
services:
  app:
    deploy:
      replicas: 3
```

### Load Balancing

Consider using Docker Swarm or Kubernetes for production scaling with load balancing.

## Support

For issues and questions:

1. Check the logs: `./docker/scripts/logs.sh`
2. Verify configuration files
3. Check Docker and Docker Compose versions
4. Review this documentation

## Contributing

When contributing:

1. Test changes in Docker environment
2. Update documentation if needed
3. Ensure scripts remain executable
4. Test with fresh container setup
