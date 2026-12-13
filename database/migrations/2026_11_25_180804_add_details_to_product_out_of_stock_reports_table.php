<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        $columns = [
            'product_id',
            'reported_by',
            'reason',
            'status',
            'processed_by',
            'processed_at',
        ];

        foreach ($columns as $column) {
            if (Schema::hasColumn('product_out_of_stock_reports', $column)) {
                continue;
            }

            Schema::table('product_out_of_stock_reports', function (Blueprint $table) use ($column) {
                switch ($column) {
                    case 'product_id':
                        $table->foreignId('product_id')
                            ->constrained('products')
                            ->cascadeOnDelete();
                        break;

                    case 'reported_by':
                        $table->foreignId('reported_by')
                            ->constrained('users')
                            ->cascadeOnDelete();
                        break;

                    case 'reason':
                        $table->text('reason');
                        break;

                    case 'status':
                        $table->string('status')->default('Pending');
                        break;

                    case 'processed_by':
                        $table->foreignId('processed_by')
                            ->nullable()
                            ->constrained('users')
                            ->nullOnDelete();
                        break;

                    case 'processed_at':
                        $table->timestamp('processed_at')->nullable();
                        break;
                }
            });
        }
    }

    public function down(): void
    {
        Schema::table('product_out_of_stock_reports', function (Blueprint $table) {
            $table->dropForeign(['processed_by']);
            $table->dropForeign(['reported_by']);
            $table->dropForeign(['product_id']);

            $table->dropColumn([
                'processed_by',
                'processed_at',
                'reported_by',
                'reason',
                'status',
                'product_id',
            ]);
        });
    }
};
