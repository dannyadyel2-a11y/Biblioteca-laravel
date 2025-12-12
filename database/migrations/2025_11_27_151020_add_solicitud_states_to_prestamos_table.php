<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Primero, actualizar los registros existentes de 'prestado' a 'aprobado'
        DB::statement("UPDATE prestamos SET estado = 'aprobado' WHERE estado = 'prestado'");
        
        // Luego, modificar el enum para incluir los nuevos estados
        DB::statement("ALTER TABLE prestamos MODIFY COLUMN estado ENUM('pendiente', 'aprobado', 'rechazado', 'devuelto', 'retrasado') DEFAULT 'pendiente'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revertir 'aprobado' a 'prestado'
        DB::statement("UPDATE prestamos SET estado = 'prestado' WHERE estado = 'aprobado'");
        
        // Revertir al enum original
        DB::statement("ALTER TABLE prestamos MODIFY COLUMN estado ENUM('prestado', 'devuelto', 'retrasado') DEFAULT 'prestado'");
    }
};
