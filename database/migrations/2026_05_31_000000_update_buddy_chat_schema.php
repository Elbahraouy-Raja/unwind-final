<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('messages')) {
            if (Schema::hasColumn('messages', 'body') && ! Schema::hasColumn('messages', 'content')) {
                Schema::table('messages', function (Blueprint $table) {
                    $table->renameColumn('body', 'content');
                });
            }

            if (! Schema::hasColumn('messages', 'content')) {
                Schema::table('messages', function (Blueprint $table) {
                    $table->text('content')->after('sender_id');
                });
            }

            if (Schema::hasColumn('messages', 'expires_at')) {
                Schema::table('messages', function (Blueprint $table) {
                    $table->dropColumn('expires_at');
                });
            }

            $this->addIndexIfMissing('messages', 'messages_buddy_request_id_created_at_index', ['buddy_request_id', 'created_at']);
            $this->addIndexIfMissing('messages', 'messages_sender_id_index', ['sender_id']);
        }

        if (Schema::hasTable('buddy_requests')) {
            $this->addIndexIfMissing('buddy_requests', 'buddy_requests_requester_id_index', ['requester_id']);
            $this->addIndexIfMissing('buddy_requests', 'buddy_requests_buddy_id_index', ['buddy_id']);
            $this->addIndexIfMissing('buddy_requests', 'buddy_requests_status_created_at_index', ['status', 'created_at']);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('messages') && Schema::hasColumn('messages', 'content') && ! Schema::hasColumn('messages', 'body')) {
            Schema::table('messages', function (Blueprint $table) {
                $table->renameColumn('content', 'body');
                $table->timestamp('expires_at')->nullable();
            });
        }
    }

    private function addIndexIfMissing(string $table, string $indexName, array $columns): void
    {
        if ($this->indexExists($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $table) use ($columns, $indexName) {
            $table->index($columns, $indexName);
        });
    }

    private function indexExists(string $table, string $indexName): bool
    {
        $driver = DB::getDriverName();

        if ($driver === 'sqlite') {
            $indexes = DB::select("PRAGMA index_list('{$table}')");

            foreach ($indexes as $index) {
                if (($index->name ?? null) === $indexName) {
                    return true;
                }
            }

            return false;
        }

        return collect(Schema::getIndexes($table))->contains(function (array $index) use ($indexName) {
            return ($index['name'] ?? null) === $indexName;
        });
    }
};
