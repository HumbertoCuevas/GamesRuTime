<?php
class SimpleLogger {
    private string $file;
    private static ?SimpleLogger $instance = null;
    public static function getInstance(): self {
        if (self::$instance === null) self::$instance = new self(dirname(__DIR__, 2) . '/logs/app.log');
        return self::$instance;
    }
    private function __construct(string $path) { $this->file = $path; }
    public function log(string $level, string $message, array $context=[]): void {
        $line = sprintf("[%s] [%s] %s %s
", date('Y-m-d H:i:s'), $level, $message, json_encode($context));
        @file_put_contents($this->file, $line, FILE_APPEND | LOCK_EX);
    }
    public function info(string $message, array $context=[]): void { $this->log('INFO', $message, $context); }
    public function error(string $message, array $context=[]): void { $this->log('ERROR', $message, $context); }
}
