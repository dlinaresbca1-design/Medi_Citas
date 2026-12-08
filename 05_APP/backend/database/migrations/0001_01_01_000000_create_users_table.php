<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/*
 * Tablas del módulo Acceso y usuarios, según ER BD/database.sql:
 * roles, users, password_reset_tokens y sessions (sesiones de Laravel,
 * SESSION_DRIVER=database).
 */
return new class extends Migration
{
    public function up(): void
    {
        // roles — Catálogo de roles (FR-002, FR-003, BR-010)
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 50)->unique();
            $table->string('descripcion', 255)->nullable();
            $table->timestamps();
        });

        // users — Cuentas de acceso (FR-001, FR-002, FR-003, FR-024)
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rol_id')
                ->constrained('roles')
                ->restrictOnDelete()
                ->restrictOnUpdate();
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('email', 150);
            $table->string('telefono', 20)->nullable();
            $table->string('username', 50);
            $table->string('password', 255);          // solo el hash (NFR-003)
            $table->boolean('estado')->default(true);  // BR-008: se desactiva, no se elimina
            $table->rememberToken();
            $table->timestamps();
        });

        // Usuario y correo únicos sin distinguir mayúsculas (database.sql, S-02).
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('CREATE UNIQUE INDEX users_username_lower_unique ON users (LOWER(username))');
            DB::statement('CREATE UNIQUE INDEX users_email_lower_unique ON users (LOWER(email))');
        } else {
            Schema::table('users', function (Blueprint $table) {
                $table->unique('username');
                $table->unique('email');
            });
        }

        // password_reset_tokens — Tabla estándar de Laravel (FR-024, NFR-006)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email', 150)->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('users');
        Schema::dropIfExists('roles');
    }
};
