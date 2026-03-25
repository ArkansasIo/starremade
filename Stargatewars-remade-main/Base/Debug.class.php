<?php
// Base::Debug.class.php
class Debug
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    function logMsg($className, $function, $message)
    {
        if (defined('DEBUG') && DEBUG) {
            $stmt = $this->pdo->prepare("INSERT INTO debug_logs (class_name, function_name, message) VALUES (:class_name, :function_name, :message)");
            $stmt->execute([
                ':class_name' => $className,
                ':function_name' => $function,
                ':message' => $message
            ]);
        }
    }

    /**
     * Static debug print method for legacy compatibility
     */
    public static function printMsg($className, $function, $message)
    {
        // You can enhance this to log to a file or database if needed
        if (defined('DEBUG') && DEBUG) {
            error_log("[$className::$function] $message");
        }
    }
}
?>
