<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // SILSILAH (Family Tree Categories)
        Schema::create('silsilahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g. "Keluarga Besar Siddik"
            $table->text('description')->nullable();
            $table->string('cover_photo')->nullable();
            $table->integer('member_count')->default(0);
            $table->timestamps();
        });

        // FAMILY MEMBERS
        Schema::create('family_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('silsilah_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('name');
            $table->enum('gender', ['male', 'female'])->default('male');
            $table->date('birth_date')->nullable();
            $table->date('death_date')->nullable();
            $table->string('birth_place')->nullable();
            $table->string('occupation')->nullable();
            $table->text('bio')->nullable();
            $table->string('photo')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            // Position in tree diagram
            $table->float('pos_x')->default(0);
            $table->float('pos_y')->default(0);
            $table->timestamps();
        });

        // FAMILY RELATIONS (who is parent of whom, spouse, etc.)
        Schema::create('family_relations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('silsilah_id')->constrained()->onDelete('cascade');
            $table->foreignId('member_from_id')->constrained('family_members')->onDelete('cascade');
            $table->foreignId('member_to_id')->constrained('family_members')->onDelete('cascade');
            // relation_type: parent, spouse, sibling
            $table->enum('relation_type', ['parent', 'spouse', 'sibling'])->default('parent');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('family_relations');
        Schema::dropIfExists('family_members');
        Schema::dropIfExists('silsilahs');
    }
};
