# NetRator Deployment Guide

## Production Deployment with Docker

### Prerequisites

1. **Server Requirements:**
   - Ubuntu 20.04+ or CentOS 8+
   - Docker 20.10+
   - Docker Compose 2.0+
   - 4GB+ RAM
   - 50GB+ disk space
   - SSL certificate

2. **Environment Setup:**
   ```bash
   # Update system
   sudo apt update && sudo apt upgrade -y
   
   # Install Docker
   curl -fsSL https://get.docker.com -o get-docker.sh
   sh get-docker.sh
   sudo usermod -aG docker $USER
   
   # Install Docker Compose
   sudo curl -L "https://github.com/docker/compose/releases/latest/download/docker-compose-$(uname -s)-$(uname -m)" -o /usr/local/bin/docker-compose
   sudo chmod +x /usr/local/bin/docker-compose
   ```

### Deployment Steps

1. **Clone Repository:**
   ```bash
   git clone https://github.com/your-org/netrater.git
   cd netrater
   ```

2. **Environment Configuration:**
   ```bash
   cp .env.example .env.production
   
   # Edit production environment variables
   nano .env.production
   ```

3. **SSL Certificate Setup:**
   ```bash
   # Using Let's Encrypt with Certbot
   sudo apt install certbot
   sudo certbot certonly --standalone -d yourdomain.com
   ```

4. **Deploy Application:**
   ```bash
   # Build and start containers
   docker-compose -f docker-compose.prod.yml up -d
   
   # Run migrations
   docker-compose -f docker-compose.prod.yml exec app php artisan migrate --force
   
   # Cache configuration
   docker-compose -f docker-compose.prod.yml exec app php artisan config:cache
   docker-compose -f docker-compose.prod.yml exec app php artisan route:cache
   docker-compose -f docker-compose.prod.yml exec app php artisan view:cache
   ```

### Monitoring and Maintenance

1. **Health Checks:**
   ```bash
   # Check application health
   curl -f http://localhost/health
   
   # Check container status
   docker-compose -f docker-compose.prod.yml ps
   
   # View logs
   docker-compose -f docker-compose.prod.yml logs app
   ```

2. **Database Backup:**
   ```bash
   # Create backup
   docker-compose -f docker-compose.prod.yml run --rm backup
   
   # Automated backup script
   echo "0 2 * * * cd /path/to/netrater && docker-compose -f docker-compose.prod.yml run --rm backup" | crontab -
   ```

3. **Queue Management:**
   ```bash
   # Monitor queues
   docker-compose -f docker-compose.prod.yml exec app php artisan queue:monitor
   
   # Restart queue workers
   docker-compose -f docker-compose.prod.yml exec app php artisan queue:restart
   ```

### Security Configuration

1. **Firewall Setup:**
   ```bash
   # UFW configuration
   sudo ufw enable
   sudo ufw allow 22/tcp
   sudo ufw allow 80/tcp
   sudo ufw allow 443/tcp
   sudo ufw deny 5432/tcp  # PostgreSQL
   sudo ufw deny 6379/tcp  # Redis
   ```

2. **SSL/TLS Configuration:**
   ```nginx
   # Add to nginx configuration
   listen 443 ssl http2;
   ssl_certificate /etc/letsencrypt/live/yourdomain.com/fullchain.pem;
   ssl_certificate_key /etc/letsencrypt/live/yourdomain.com/privkey.pem;
   ssl_protocols TLSv1.2 TLSv1.3;
   ssl_ciphers ECDHE-RSA-AES256-GCM-SHA512:DHE-RSA-AES256-GCM-SHA512;
   ```

### Performance Optimization

1. **Redis Configuration:**
   ```redis
   # /etc/redis/redis.conf
   maxmemory 1gb
   maxmemory-policy allkeys-lru
   save 900 1
   save 300 10
   save 60 10000
   ```

2. **PostgreSQL Tuning:**
   ```postgresql
   # postgresql.conf
   shared_buffers = 256MB
   effective_cache_size = 1GB
   maintenance_work_mem = 64MB
   checkpoint_completion_target = 0.9
   wal_buffers = 16MB
   default_statistics_target = 100
   ```

### Scaling Considerations

1. **Horizontal Scaling:**
   ```yaml
   # docker-compose.scale.yml
   services:
     app:
       deploy:
         replicas: 3
     
     queue-worker:
       deploy:
         replicas: 5
   ```

2. **Load Balancer Configuration:**
   ```nginx
   upstream netrater_backend {
       server app1:80;
       server app2:80;
       server app3:80;
   }
   ```

### Troubleshooting

1. **Common Issues:**
   ```bash
   # Application not starting
   docker-compose -f docker-compose.prod.yml logs app
   
   # Database connection issues
   docker-compose -f docker-compose.prod.yml exec postgres pg_isready
   
   # Queue workers not processing
   docker-compose -f docker-compose.prod.yml exec app php artisan horizon:status
   ```

2. **Performance Issues:**
   ```bash
   # Check resource usage
   docker stats
   
   # Database performance
   docker-compose -f docker-compose.prod.yml exec postgres psql -U netrater -c "SELECT * FROM pg_stat_activity;"
   
   # Redis memory usage
   docker-compose -f docker-compose.prod.yml exec redis redis-cli info memory
   ```

### Backup and Recovery

1. **Automated Backup Script:**
   ```bash
   #!/bin/bash
   # backup.sh
   
   DATE=$(date +%Y%m%d_%H%M%S)
   BACKUP_DIR="/backups"
   
   # Database backup
   docker-compose -f docker-compose.prod.yml exec -T postgres pg_dump -U netrater netrater > $BACKUP_DIR/db_$DATE.sql
   
   # File backup
   tar -czf $BACKUP_DIR/files_$DATE.tar.gz storage/app/public
   
   # Clean old backups (keep 30 days)
   find $BACKUP_DIR -name "*.sql" -mtime +30 -delete
   find $BACKUP_DIR -name "*.tar.gz" -mtime +30 -delete
   ```

2. **Recovery Process:**
   ```bash
   # Database recovery
   cat backup.sql | docker-compose -f docker-compose.prod.yml exec -T postgres psql -U netrater netrater
   
   # File recovery
   tar -xzf files_backup.tar.gz -C storage/app/public
   ```

### Security Checklist

- [ ] SSL/TLS certificates configured
- [ ] Firewall rules implemented
- [ ] Database access restricted
- [ ] Application secrets secured
- [ ] Regular security updates
- [ ] Audit logging enabled
- [ ] Backup encryption enabled
- [ ] Access controls implemented
- [ ] Security headers configured
- [ ] Rate limiting enabled

### Monitoring and Alerting

1. **Prometheus Metrics:**
   ```bash
   # Access metrics
   curl http://localhost:9090/metrics
   ```

2. **Log Aggregation:**
   ```bash
   # Ship logs to external service
   docker-compose -f docker-compose.prod.yml logs app | logger -t netrater
   ```

### Update Process

1. **Rolling Updates:**
   ```bash
   # Pull latest changes
   git pull origin main
   
   # Build new image
   docker-compose -f docker-compose.prod.yml build
   
   # Rolling update
   docker-compose -f docker-compose.prod.yml up -d
   
   # Run migrations
   docker-compose -f docker-compose.prod.yml exec app php artisan migrate --force
   
   # Clear caches
   docker-compose -f docker-compose.prod.yml exec app php artisan cache:clear
   ```

This deployment guide ensures a robust, secure, and scalable production environment for NetRator.
