 <?php                                                                    │ │
│ │ /**                                                                      │ │
│ │  * Universal Database Configuration for XAMPP and MAMP                   │ │
│ │  * Auto-detects environment and sets appropriate connection parameters   │ │
│ │  */                                                                      │ │
│ │                                                                          │ │
│ │ // Environment Detection Logic                                           │ │
│ │ function detectEnvironment() {                                           │ │
│ │     // Check for MAMP indicators                                         │ │
│ │     $isMAMP = (                                                          │ │
│ │         strpos(__DIR__, '/MAMP/') !== false ||                           │ │
│ │         is_dir('/Applications/MAMP/') ||                                 │ │
│ │         file_exists('/Applications/MAMP/conf/apache/httpd.conf')         │ │
│ │     );                                                                   │ │
│ │                                                                          │ │
│ │     // Check for XAMPP indicators                                        │ │
│ │     $isXAMPP = (                                                         │ │
│ │         strpos(__DIR__, '/xampp/') !== false ||                          │ │
│ │         is_dir('/opt/lampp/') ||                                         │ │
│ │         is_dir('C:/xampp/') ||                                           │ │
│ │         file_exists('/opt/lampp/etc/httpd.conf')                         │ │
│ │     );                                                                   │ │
│ │                                                                          │ │
│ │     if ($isMAMP) return 'MAMP';                                          │ │
│ │     if ($isXAMPP) return 'XAMPP';                                        │ │
│ │                                                                          │ │
│ │     // Default fallback                                                  │ │
│ │     return 'UNKNOWN';                                                    │ │
│ │ }                                                                        │ │
│ │                                                                          │ │
│ │ // Get environment and set configuration                                 │ │
│ │ $environment = detectEnvironment();                                      │ │
│ │                                                                          │ │
│ │ switch ($environment) {                                                  │ │
│ │     case 'MAMP':                                                         │ │
│ │         $host = 'localhost';                                             │ │
│ │         $port = '8889'; // MAMP default MySQL port                       │ │
│ │         $user = 'root';                                                  │ │
│ │         $pass = 'root'; // MAMP default password                         │ │
│ │         break;                                                           │ │
│ │                                                                          │ │
│ │     case 'XAMPP':                                                        │ │
│ │         $host = 'localhost';                                             │ │
│ │         $port = '3306'; // XAMPP default MySQL port                      │ │
│ │         $user = 'root';                                                  │ │
│ │         $pass = ''; // XAMPP default (no password)                       │ │
│ │         break;                                                           │ │
│ │                                                                          │ │
│ │     default:                                                             │ │
│ │         // Fallback - try common settings                                │ │
│ │         $host = 'localhost';                                             │ │
│ │         $port = '3306';                                                  │ │
│ │         $user = 'root';                                                  │ │
│ │         $pass = '';                                                      │ │
│ │         break;                                                           │ │
│ │ }                                                                        │ │
│ │                                                                          │ │
│ │ $db = 'book_review';                                                     │ │
│ │ $charset = 'utf8mb4';                                                    │ │
│ │ $dsn = "mysql:host=$host;port=$port;dbname=$db;charset=$charset";        │ │
│ │                                                                          │ │
│ │ $options = [                                                             │ │
│ │     PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,                         │ │
│ │     PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,                    │ │
│ │ ];                                                                       │ │
│ │                                                                          │ │
│ │ try {                                                                    │ │
│ │     $pdo = new PDO($dsn, $user, $pass, $options);                        │ │
│ │     // Optional: Log successful connection for debugging                 │ │
│ │     // error_log("Database connected successfully using $environment     │ │
│ │ configuration");                                                         │ │
│ │ } catch (PDOException $e) {                                              │ │
│ │     $error_msg = "Database connection failed ($environment): " .         │ │
│ │ $e->getMessage();                                                        │ │
│ │     error_log($error_msg);                                               │ │
│ │     die($error_msg);                                                     │ │
│ │ }                                                                        │ │
│ │ ?> 