<?php

namespace App\Enums;

enum NotificationType: string
{
    case INFO = 'info';
    case SUCCESS = 'success';
    case WARNING = 'warning';
    case ERROR = 'error';

    public function label(): string
    {
        return match ($this) {
            self::INFO => 'Information',
            self::SUCCESS => 'Success',
            self::WARNING => 'Warning',
            self::ERROR => 'Error',
        };
    }

    public function cssClass(): string
    {
        return match ($this) {
            self::INFO => 'bg-accent-100 dark:bg-accent-900/50',
            self::SUCCESS => 'bg-success-100 dark:bg-success-900/50',
            self::WARNING => 'bg-warning-100 dark:bg-warning-900/50',
            self::ERROR => 'bg-danger-100 dark:bg-danger-900/50',
        };
    }
}
