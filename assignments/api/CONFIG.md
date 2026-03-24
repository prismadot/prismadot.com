# Configuration Guide

Complete configuration reference for the PHP backend.

## Environment Variables (.env)

### Database Configuration

```env
# MySQL connection
DB_HOST=localhost              # Database server hostname
DB_PORT=3306                   # Database port (default: 3306)
DB_NAME=assignment_tracker     # Database name
DB_USER=root                   # Database user
DB_PASSWORD=                   # Database password
```

### JWT Configuration

```env
# JWT authentication
JWT_SECRET=your_secret_key    # Secret key for signing tokens
JWT_ALGORITHM=HS256           # Algorithm (HS256, HS384, HS512)
JWT_EXPIRATION=86400          # Token expiration in seconds (24 hours)
```

### Application Settings

```env
# Application environment
APP_ENV=development           # Environment: development|production
APP_DEBUG=true                # Debug mode: true|false
APP_URL=http://localhost:8000 # Application base URL
```

### CORS Configuration

```env
# Cross-Origin Resource Sharing
CORS_ALLOWED_ORIGINS=http://localhost:5173,http://localhost:3000
# Comma-separated list of allowed origins
```

### File Upload Configuration

```env
# File upload settings
MAX_FILE_SIZE=10485760        # Maximum file size in bytes (10MB)
UPLOAD_DIR=uploads            # Upload directory (relative path)
ALLOWED_FILE_TYPES=pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,gif,zip
# Comma-separated list of allowed file extensions
```

### Email Configuration (Optional)

```env
# SMTP configuration for email notifications
MAIL_DRIVER=smtp              # Driver: smtp|sendmail|mailgun
MAIL_HOST=smtp.mailtrap.io    # SMTP host
MAIL_PORT=465                 # SMTP port
MAIL_USERNAME=                # SMTP username
MAIL_PASSWORD=                # SMTP password
MAIL_FROM_ADDRESS=noreply@prismadot.com
```

### Hostinger Specific

```env
HOSTINGER_MODE=false          # Enable Hostinger-specific optimizations
```

## Directory Structure

```
backend-php/
├── src/
│   ├── config/
│   │   ├── env.php           # Load environment variables
│   │   └── database.php      # Database connection
│   ├── controllers/          # Request handlers
│   │   ├── AuthController.php
│   │   ├── UserController.php
│   │   ├── AssignmentController.php
│   │   ├── SubmissionController.php
│   │   ├── FileController.php
│   │   └── HealthController.php
│   ├── services/             # Business logic
│   │   ├── AuthService.php
│   │   ├── UserService.php
│   │   ├── AssignmentService.php
│   │   ├── SubmissionService.php
│   │   └── FileService.php
│   ├── middleware/           # Request middleware
│   │   ├── CORS.php          # CORS handling
│   │   ├── Auth.php          # JWT authentication
│   │   └── ErrorHandler.php  # Error handling
│   └── utils/                # Utility classes
│       ├── JWT.php           # JWT token operations
│       ├── Response.php      # API response formatting
│       ├── Logger.php        # Logging utility
│       ├── UUID.php          # UUID generation
│       └── Validation.php    # Input validation
├── logs/                     # Application logs (auto-created)
├── uploads/                  # User uploaded files
├── index.php                 # Main application entry point
├── .htaccess                 # Apache rewrite rules
├── .env                      # Environment configuration
├── .env.example              # Environment template
├── database.sql              # MySQL schema
├── README.md                 # Project README
├── SETUP_GUIDE.md            # Setup instructions
├── DEPLOYMENT.md             # Deployment guide
├── API_DOCUMENTATION.md      # Complete API docs
└── CONFIG.md                 # This file
```

## Configuration by Environment

### Development

```env
APP_ENV=development
APP_DEBUG=true
APP_URL=http://localhost:8000
CORS_ALLOWED_ORIGINS=http://localhost:5173,http://localhost:3000
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=
```

### Production (Hostinger)

```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com
CORS_ALLOWED_ORIGINS=https://yourdomain.com,https://app.yourdomain.com
DB_HOST=<hostinger-host>
DB_USER=<hostinger-user>
DB_PASSWORD=<hostinger-password>
JWT_SECRET=GeneratedSecureKeyWithBin2Hex
```

## Database Configuration

### Connection Parameters

The database is configured via environment variables:

```php
// In src/config/database.php
$dsn = 'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4';

$pdo = new PDO(
    $dsn,
    DB_USER,
    DB_PASSWORD,
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
    ]
);
```

### Database Schema

Four main tables:

1. **users** - User accounts (students and admins)
2. **assignments** - Assignment details
3. **assignment_students** - Many-to-many relationship
4. **submissions** - Student submissions

See `database.sql` for complete schema.

## Security Configuration

### JWT Configuration

```env
JWT_SECRET=your_secret_key                    # Must be changed in production!
JWT_ALGORITHM=HS256                           # HMAC with SHA-256
JWT_EXPIRATION=86400                          # 24 hours in seconds
```

### Password Security

Passwords are hashed using bcrypt:

```php
$passwordHash = password_hash($password, PASSWORD_BCRYPT);
// Cost factor: 10 (default, increase to 12 for higher security)
```

### CORS Security

```env
CORS_ALLOWED_ORIGINS=https://yourdomain.com
# Only these origins can access the API
```

### File Upload Security

```env
MAX_FILE_SIZE=10485760                        # 10MB default
ALLOWED_FILE_TYPES=pdf,doc,docx,xls,xlsx...  # Whitelist allowed types
```

Files are:
- Renamed with UUID to prevent collisions
- Stored outside web root (optional)
- Scanned for dangerous extensions

## Performance Configuration

### Connection Pooling

Not directly configurable in PHP, but Hostinger may provide caching:

```env
# Optional Hostinger features
HOSTINGER_MODE=true           # Enable Hostinger optimizations
```

### Query Optimization

Database indexes are configured in `database.sql`:

```sql
CREATE INDEX idx_email ON users(email);
CREATE INDEX idx_deadline ON assignments(deadline);
CREATE INDEX idx_student_id ON submissions(student_id);
```

### Caching (Optional)

Can be added to `.env`:

```env
CACHE_DRIVER=file             # file|redis|memcached
CACHE_TTL=3600                # Cache time-to-live in seconds
```

### Log Rotation

Logs are created daily and stored in `logs/`:

```
logs/2024-01-22.log
logs/2024-01-23.log
```

## Logging Configuration

### Log Levels

```env
APP_DEBUG=true                 # Enable DEBUG level logs
```

### Log Locations

- Application logs: `logs/YYYY-MM-DD.log`
- Error logs: `logs/YYYY-MM-DD.log` (if APP_DEBUG=true)
- System errors: PHP error log

### Log Format

```
[2024-01-22 10:30:45] INFO: Request: POST /api/auth/login
[2024-01-22 10:30:46] ERROR: Database connection failed: Connection refused
```

## Features Configuration

### Authentication

```env
JWT_EXPIRATION=86400                          # 24 hours
JWT_ALGORITHM=HS256                           # HMAC-SHA256
```

Supports:
- Registration (students)
- Login
- Token refresh
- Role-based access (student/admin)

### File Upload

```env
MAX_FILE_SIZE=10485760                        # 10MB
UPLOAD_DIR=uploads                            # Relative to backend-php
ALLOWED_FILE_TYPES=pdf,doc,docx,xls,xlsx,ppt,pptx,jpg,jpeg,png,gif,zip
```

### User Management

Features:
- Profile management
- User listing (admin)
- User deletion (admin)
- Password management

### Assignment Management

Features:
- Create assignments (admin)
- Assign to multiple students
- Attach files
- Update/delete assignments

### Submission System

Features:
- Students submit with files
- Admin feedback
- Status tracking
- Deadline enforcement (optional)

## Hostinger-Specific Configuration

### Shared Hosting Compatibility

```env
HOSTINGER_MODE=false                          # Set to true for Hostinger
```

Compatibility features:
- Relative path handling
- Shared resource limits
- File permission handling
- Database user restrictions

### PHP Configuration

Required PHP extensions:
- `php-pdo` - Database access
- `php-gd` - Image handling (optional)
- `php-curl` - HTTP requests (optional)

Check in Hostinger:
- **PHP Modules** - Verify required modules are enabled
- **PHP Configuration** - Review memory and execution limits

### Database User Restrictions

Hostinger may provide limited database users:

```
DB_USER=u946701582_tracker_user
DB_PASSWORD=<generated-password>
DB_HOST=localhost
```

These users typically have access to their assigned database only.

## Troubleshooting Configuration

### Database Connection Issues

1. Verify credentials:
   ```bash
   mysql -h DB_HOST -u DB_USER -p DB_PASSWORD -e "use DB_NAME; SELECT 1;"
   ```

2. Check firewall/network:
   - Local: Usually localhost:3306
   - Hostinger: May need SSL or specific host

3. Verify user privileges:
   ```sql
   SHOW GRANTS FOR 'user'@'host';
   ```

### CORS Issues

Check CORS_ALLOWED_ORIGINS:
- Must match frontend URL exactly
- Include protocol (http:// or https://)
- Separate multiple origins with comma
- Test with curl: `curl -H "Origin: ..." `

### File Upload Issues

Check configuration:
- MAX_FILE_SIZE in bytes (not MB)
- UPLOAD_DIR exists and is writable (755)
- PHP upload limits not exceeded

### Performance Issues

Review logs for:
- Slow queries
- High memory usage
- Connection timeouts
- File system issues

## Best Practices

1. **Environment Variables**
   - Always use .env for configuration
   - Never commit .env to version control
   - Use strong JWT_SECRET in production

2. **Database**
   - Regular backups
   - Monitor disk usage
   - Optimize queries
   - Use indexes

3. **Security**
   - Keep dependencies updated
   - Regular security audits
   - Monitor access logs
   - Enable HTTPS

4. **Performance**
   - Enable caching
   - Optimize database queries
   - Use CDN for static files
   - Monitor server resources

5. **Logging**
   - Review logs regularly
   - Configure log rotation
   - Set up alerts for errors
   - Monitor performance metrics

