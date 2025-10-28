# PHP .env Setup Guide - Manual MVC Format

## Overview
This guide explains how to set up and use `.env` files in a PHP application using a manual MVC structure.

## File Structure
```
/vercel/sandbox/
├── .env                          # Your actual environment variables (DO NOT commit)
├── .env.example                  # Template for environment variables
├── bootstrap.php                 # Application bootstrap file
├── config/
│   ├── Env.php                  # Environment variable loader
│   ├── Config.php               # Configuration helper
│   └── Database.php             # Database connection using env vars
├── app/
│   ├── controllers/
│   │   └── BaseController.php   # Base controller
│   └── models/
│       └── BaseModel.php        # Base model with DB access
├── public/
│   └── index.php                # Entry point
└── views/                        # Your view files
```

## Setup Steps

### 1. Create Your .env File
Copy the `.env.example` file to `.env`:
```bash
cp .env.example .env
```

### 2. Edit Your .env File
Open `.env` and add your actual configuration:
```env
DB_HOST=localhost
DB_PORT=3306
DB_NAME=my_database
DB_USER=root
DB_PASS=secret_password

APP_NAME=MyAwesomeApp
APP_ENV=development
APP_DEBUG=true
APP_URL=http://localhost:8000
```

### 3. Add .env to .gitignore
Make sure `.env` is in your `.gitignore` file:
```
.env
```

## How to Use Environment Variables

### Method 1: Using Env Class (Direct Access)

```php
<?php
require_once __DIR__ . '/bootstrap.php';

use Config\Env;

// Get a single environment variable
$dbHost = Env::get('DB_HOST');

// Get with default value
$apiKey = Env::get('API_KEY', 'default-key');

// Check if variable exists
if (Env::has('DB_HOST')) {
    echo "Database host is configured";
}

// Convert to boolean
$debug = Env::toBool(Env::get('APP_DEBUG')); // true or false

// Get all variables
$allVars = Env::all();
```

### Method 2: Using Config Class (Structured Access with Dot Notation)

```php
<?php
require_once __DIR__ . '/bootstrap.php';

use Config\Config;

// Access using dot notation
$appName = Config::get('app.name');
$dbHost = Config::get('database.host');
$mailHost = Config::get('mail.host');

// With default value
$timeout = Config::get('app.timeout', 30);
```

### Method 3: In Controllers

```php
<?php
namespace App\Controllers;

use Config\Env;
use Config\Config;

class UserController extends BaseController
{
    public function index()
    {
        // Using Env class
        $appName = Env::get('APP_NAME');
        
        // Using Config class
        $debug = Config::get('app.debug');
        
        // Pass to view
        $this->view('users/index', [
            'appName' => $appName,
            'debug' => $debug
        ]);
    }
}
```

### Method 4: In Models (Database Connection)

```php
<?php
namespace App\Models;

class User extends BaseModel
{
    protected $table = 'users';
    
    // The BaseModel automatically uses Database class
    // which loads credentials from .env file
    
    public function getAllUsers()
    {
        return $this->all();
    }
}

// Usage:
$userModel = new User();
$users = $userModel->getAllUsers();
```

### Method 5: In Views

```php
<?php
// In your view file
use Config\Env;
use Config\Config;
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo Config::get('app.name'); ?></title>
</head>
<body>
    <h1>Welcome to <?php echo Env::get('APP_NAME'); ?></h1>
    
    <?php if (Config::get('app.debug')): ?>
        <div class="debug-info">Debug mode is enabled</div>
    <?php endif; ?>
</body>
</html>
```

## Complete Example

### Example Controller
```php
<?php
namespace App\Controllers;

use Config\Env;
use Config\Config;
use App\Models\User;

class HomeController extends BaseController
{
    public function index()
    {
        // Get environment variables
        $appName = Config::get('app.name');
        $environment = Env::get('APP_ENV');
        
        // Use database (credentials from .env)
        $userModel = new User();
        $users = $userModel->all();
        
        // Render view
        $this->view('home', [
            'appName' => $appName,
            'environment' => $environment,
            'users' => $users
        ]);
    }
    
    public function apiExample()
    {
        // Return JSON response
        $this->json([
            'app' => Config::get('app.name'),
            'version' => '1.0.0',
            'environment' => Env::get('APP_ENV')
        ]);
    }
}
```

## Key Features

### 1. Automatic Loading
The `bootstrap.php` file automatically loads `.env` when included:
```php
require_once __DIR__ . '/bootstrap.php';
// .env is now loaded!
```

### 2. Type Conversion
```php
// String to boolean
$debug = Env::toBool(Env::get('APP_DEBUG')); // true/false

// String to integer
$port = (int) Env::get('DB_PORT'); // 3306
```

### 3. Default Values
```php
// If CACHE_DRIVER doesn't exist, use 'file'
$cacheDriver = Env::get('CACHE_DRIVER', 'file');
```

### 4. Checking Existence
```php
if (Env::has('API_KEY')) {
    // API key is configured
} else {
    throw new Exception('API_KEY not configured');
}
```

## Security Best Practices

1. **Never commit .env file** - Add it to `.gitignore`
2. **Use .env.example** - Commit this as a template
3. **Validate required variables** - Check critical vars on bootstrap
4. **Use strong keys** - Generate secure random keys for APP_KEY
5. **Different .env per environment** - Use `.env.local`, `.env.production`, etc.

## Common Use Cases

### Database Connection
```php
use Config\Database;

$db = Database::getInstance()->getConnection();
$stmt = $db->query("SELECT * FROM users");
```

### Email Configuration
```php
$mailConfig = [
    'host' => Config::get('mail.host'),
    'port' => Config::get('mail.port'),
    'username' => Config::get('mail.username'),
    'password' => Config::get('mail.password'),
];
```

### API Keys
```php
$apiKey = Env::get('STRIPE_API_KEY');
$apiSecret = Env::get('STRIPE_SECRET_KEY');
```

## Troubleshooting

### .env file not found
```php
// Specify custom path
Env::load('/path/to/your/.env');
```

### Variable not loading
```php
// Check if loaded
var_dump(Env::all());

// Check specific variable
var_dump(Env::get('YOUR_VAR'));
```

### Permission issues
```bash
chmod 644 .env
```

## Testing

Create a test file to verify your setup:
```php
<?php
require_once __DIR__ . '/bootstrap.php';

use Config\Env;

echo "Testing .env configuration:\n\n";

$vars = ['APP_NAME', 'APP_ENV', 'DB_HOST', 'DB_NAME'];

foreach ($vars as $var) {
    $value = Env::get($var, 'NOT SET');
    echo "{$var}: {$value}\n";
}
```

Run it:
```bash
php test.php
```

## Summary

- **Create** `.env` file from `.env.example`
- **Load** automatically via `bootstrap.php`
- **Access** using `Env::get()` or `Config::get()`
- **Secure** by adding `.env` to `.gitignore`
- **Use** in controllers, models, and views as needed
