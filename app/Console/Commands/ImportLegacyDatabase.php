<?php

namespace App\Console\Commands;

use App\Exceptions\LegacyImportConflict;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ImportLegacyDatabase extends Command
{
    protected $signature = 'merene:import-legacy {path? : Path to the original consultations.sqlite file}';

    protected $description = 'Import legacy Merene records from SQLite without modifying the source database';

    public function handle(): int
    {
        $source = $this->argument('path') ?: config('database.connections.legacy.database');
        if (! is_string($source) || $source === '' || ! is_file($source)) {
            $this->error('Provide the existing legacy SQLite database file; no source file was changed.');

            return self::FAILURE;
        }

        if (DB::connection()->getDriverName() !== 'sqlite') {
            $this->error('The Laravel target connection must be SQLite.');

            return self::FAILURE;
        }

        $sourcePath = realpath($source);
        $targetPath = realpath((string) DB::connection()->getDatabaseName());
        if ($sourcePath === false || ($targetPath !== false && $sourcePath === $targetPath)) {
            $this->error('The legacy source must be a different file from the Laravel database.');

            return self::FAILURE;
        }

        config(['database.connections.legacy.database' => $sourcePath]);
        DB::purge('legacy');
        $legacy = DB::connection('legacy');
        $legacy->getPdo()->exec('PRAGMA query_only = ON');

        if ($legacy->selectOne('PRAGMA integrity_check')->integrity_check !== 'ok') {
            $this->error('The legacy database failed its integrity check; import was stopped.');

            return self::FAILURE;
        }

        $required = [
            'consultation_requests' => ['id', 'created_at', 'name', 'email', 'country_of_interest', 'help_needed'],
            'site_content' => ['id', 'kind', 'title', 'body', 'mime', 'media'],
        ];
        foreach ($required as $table => $columns) {
            $actual = $legacy->getSchemaBuilder()->getColumnListing($table);
            if (array_diff($columns, $actual)) {
                throw new RuntimeException("Legacy table {$table} does not match the expected schema.");
            }
        }

        $counts = [
            'consultations_imported' => 0,
            'consultations_skipped' => 0,
            'content_imported' => 0,
            'content_skipped' => 0,
        ];

        try {
            DB::transaction(function () use ($legacy, &$counts): void {
                foreach ($legacy->table('consultation_requests')->orderBy('id')->cursor() as $row) {
                    $existing = DB::table('consultation_requests')->where('id', $row->id)->first();
                    if ($existing) {
                        foreach (['created_at', 'name', 'email', 'country_of_interest', 'help_needed'] as $column) {
                            if ($existing->{$column} !== $row->{$column}) {
                                throw new LegacyImportConflict("Legacy consultation ID {$row->id} conflicts with different target data in {$column}.");
                            }
                        }
                        $counts['consultations_skipped']++;
                        continue;
                    }

                    DB::table('consultation_requests')->insert((array) $row);
                    $counts['consultations_imported']++;
                }

                foreach ($legacy->table('site_content')->orderBy('id')->cursor() as $row) {
                    $existing = DB::table('site_content')->where('id', $row->id)->first();
                    if ($existing) {
                        foreach (['kind', 'title', 'body', 'mime', 'media'] as $column) {
                            if ($existing->{$column} !== $row->{$column}) {
                                throw new LegacyImportConflict("Legacy content ID {$row->id} conflicts with different target data.");
                            }
                        }
                        $counts['content_skipped']++;
                        continue;
                    }

                    DB::table('site_content')->insert([
                        'id' => $row->id,
                        'kind' => $row->kind,
                        'title' => $row->title,
                        'body' => $row->body,
                        'mime' => $row->mime,
                        'media' => $row->media,
                        'storage_path' => null,
                    ]);
                    $counts['content_imported']++;
                }
            });
        } catch (LegacyImportConflict $exception) {
            $this->error($exception->getMessage());

            return self::FAILURE;
        }

        foreach ($counts as $label => $count) {
            $this->line(str_replace('_', ' ', ucfirst($label)).': '.$count);
        }
        $this->info('Import completed. The legacy SQLite connection was opened query-only.');

        return self::SUCCESS;
    }
}
