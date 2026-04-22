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
        Schema::create('detail_pelaksanaan_spmb', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pelaksanaan_spmb_id')->constrained('pelaksanaan_spmb')->cascadeOnDelete();

            $table->string('jenis_data')->index();
            $table->string('judul_detail');
            $table->string('item_key')->nullable()->index();
            $table->string('parent_key')->nullable()->index();
            $table->string('group_key')->nullable()->index();

            $table->enum('tipe_nilai', ['angka', 'persen', 'teks', 'json'])->default('angka');
            $table->decimal('nilai_angka', 20, 4)->nullable();
            $table->text('nilai_teks')->nullable();
            $table->json('nilai_json')->nullable();

            $table->unsignedInteger('urutan')->default(0)->index();
            $table->json('metadata')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('deleted_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['jenis_data', 'pelaksanaan_spmb_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pelaksanaan_spmb');
    }
};
