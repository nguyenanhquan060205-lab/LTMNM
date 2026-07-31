<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('tin_tucs')) {
            Schema::table('tin_tucs', function (Blueprint $table) {
                if (!Schema::hasColumn('tin_tucs', 'hinhanh_path')) {
                    $table->string('hinhanh_path', 255)->nullable()->after('hinhanh');
                }
                if (!Schema::hasColumn('tin_tucs', 'danhmuc_id')) {
                    $table->foreignId('danhmuc_id')->nullable()->after('id')->constrained('danh_mucs')->nullOnDelete();
                }
                if (!Schema::hasColumn('tin_tucs', 'deleted_at')) {
                    $table->softDeletes();
                }
                if (!Schema::hasColumn('tin_tucs', 'trang_thai')) {
                    $table->enum('trang_thai', ['draft', 'published'])->default('draft')->after('ngaydang');
                }
                if (!Schema::hasColumn('tin_tucs', 'slug')) {
                    $table->string('slug', 255)->nullable()->unique()->after('tieude');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('tin_tucs')) {
            Schema::table('tin_tucs', function (Blueprint $table) {
                if (Schema::hasColumn('tin_tucs', 'hinhanh_path')) $table->dropColumn('hinhanh_path');
                if (Schema::hasColumn('tin_tucs', 'danhmuc_id')) $table->dropConstrainedForeignId('danhmuc_id');
                if (Schema::hasColumn('tin_tucs', 'deleted_at')) $table->dropSoftDeletes();
                if (Schema::hasColumn('tin_tucs', 'trang_thai')) $table->dropColumn('trang_thai');
                if (Schema::hasColumn('tin_tucs', 'slug')) $table->dropColumn('slug');
            });
        }
    }
};
