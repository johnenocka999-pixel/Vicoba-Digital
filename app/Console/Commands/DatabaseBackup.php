<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class DatabaseBackup extends Command
{
    protected $signature = 'vicoba:backup
                            {--database=mysql : Database connection name}
                            {--disk=local : Storage disk (local or s3)}
                            {--keep=30 : Number of backups to retain}
                            {--compress : Gzip compress the backup (PHP gzencode, no external binary)}
                            {--tables= : Comma-separated table list}';

    protected $description = 'Backup the VICOBA database with compression and retention';

    public function handle(): int
    {
        $disk = $this->option('disk');
        $keep = (int) $this->option('keep');
        $compress = (bool) $this->option('compress');
        $db = config('database.connections.'.$this->option('database'));

        if (! $db) {
            $this->error("Database connection '{$this->option('database')}' not found.");

            return Command::FAILURE;
        }

        $mysqldump = $this->findBinary('mysqldump', [
            env('MYSQLDUMP_PATH'),
            'C:\xampp\mysql\bin\mysqldump.exe',
            'C:\laragon\bin\mysql\mysql-8.0.31\bin\mysqldump.exe',
            '/usr/bin/mysqldump',
            '/usr/local/bin/mysqldump',
        ]);

        if (! $mysqldump) {
            $this->error('mysqldump binary not found. Set MYSQLDUMP_PATH in .env or add the MySQL bin folder to your PATH.');

            return Command::FAILURE;
        }

        $timestamp = now()->format('Y-m-d-H-i-s');
        $filename = "backup-{$timestamp}.sql";
        $localPath = storage_path('app/backups/'.$filename);

        if (! is_dir(dirname($localPath))) {
            mkdir(dirname($localPath), 0755, true);
        }

        $args = [
            $mysqldump,
            '--single-transaction',
            '--routines',
            '--triggers',
            '--quick',
            '--result-file='.$localPath,
            '--user='.$db['username'],
            '--host='.$db['host'],
            '--port='.$db['port'],
            $db['database'],
        ];

        $tables = $this->option('tables');
        if ($tables) {
            $args[] = '--tables';
            foreach (explode(',', $tables) as $table) {
                $table = trim($table);
                if ($table !== '') {
                    $args[] = $table;
                }
            }
        }

        $env = null;
        if (! empty($db['password'])) {
            $env = ['MYSQL_PWD' => $db['password']];
        }

        $process = new Process($args, null, $env);
        $process->setTimeout(null);
        $process->run();

        if (! $process->isSuccessful() || ! file_exists($localPath) || filesize($localPath) === 0) {
            $this->error('Database backup failed: '.trim($process->getErrorOutput() ?: $process->getOutput()));
            Log::error('VICOBA backup failed', ['database' => $db['database']]);

            return Command::FAILURE;
        }

        $finalFilename = $filename;
        if ($compress) {
            $compressed = $localPath.'.gz';
            $data = file_get_contents($localPath);
            if ($data !== false && file_put_contents($compressed, gzencode($data, 6)) !== false) {
                @unlink($localPath);
                $localPath = $compressed;
                $finalFilename = $filename.'.gz';
            }
        }

        $storePath = 'backups/'.$finalFilename;
        $bytes = filesize($localPath);
        Storage::disk($disk)->put($storePath, file_get_contents($localPath));
        @unlink($localPath);

        $this->info("Backup saved: {$storePath} (".$this->formatBytes($bytes).')');

        $this->cleanup($disk, $keep);

        return Command::SUCCESS;
    }

    /**
     * Locate an executable on Windows or Unix by checking known paths first,
     * then falling back to `where`/`which` on the system PATH.
     */
    protected function findBinary(string $name, array $candidates): ?string
    {
        foreach (array_filter(array_map('trim', $candidates)) as $candidate) {
            if (is_file($candidate) && is_executable($candidate)) {
                return $candidate;
            }
        }

        $where = DIRECTORY_SEPARATOR === '\\'
            ? Process::fromShellCommandline('where '.$name)
            : Process::fromShellCommandline('which '.$name);

        $where->run();
        $path = trim($where->getOutput());
        if ($where->isSuccessful() && $path !== '') {
            return strtok($path, "\r\n");
        }

        return null;
    }

    protected function cleanup(string $disk, int $keep): void
    {
        $files = collect(Storage::disk($disk)->files('backups'))
            ->filter(fn ($f) => str_starts_with(basename($f), 'backup-'))
            ->sort();

        $remove = $files->slice(0, max(0, $files->count() - $keep));
        foreach ($remove as $file) {
            Storage::disk($disk)->delete($file);
        }

        if ($remove->isNotEmpty()) {
            $this->line("Cleaned up {$remove->count()} old backup(s).");
        }
    }

    protected function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB'];
        $i = 0;
        while ($bytes >= 1024 && $i < 3) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2).' '.$units[$i];
    }
}
