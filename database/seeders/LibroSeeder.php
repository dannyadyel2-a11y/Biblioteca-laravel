<?php

namespace Database\Seeders;

use App\Models\Libro;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LibroSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $libros = [
            ['titulo' => 'Cien años de soledad', 'autor' => 'Gabriel García Márquez', 'categoria_id' => 1, 'anio' => 1967, 'isbn' => '978-0307474728', 'stock' => 5, 'descripcion' => 'Una obra maestra del realismo mágico'],
            ['titulo' => 'Don Quijote de la Mancha', 'autor' => 'Miguel de Cervantes', 'categoria_id' => 1, 'anio' => 1605, 'isbn' => '978-0060934347', 'stock' => 3, 'descripcion' => 'La novela más importante de la literatura española'],
            ['titulo' => 'El origen de las especies', 'autor' => 'Charles Darwin', 'categoria_id' => 3, 'anio' => 1859, 'isbn' => '978-0451529060', 'stock' => 4, 'descripcion' => 'Fundamentos de la teoría de la evolución'],
            ['titulo' => 'Breve historia del tiempo', 'autor' => 'Stephen Hawking', 'categoria_id' => 3, 'anio' => 1988, 'isbn' => '978-0553380163', 'stock' => 6, 'descripcion' => 'Una introducción a la cosmología moderna'],
            ['titulo' => '1984', 'autor' => 'George Orwell', 'categoria_id' => 1, 'anio' => 1949, 'isbn' => '978-0451524935', 'stock' => 7, 'descripcion' => 'Distopía sobre el totalitarismo'],
            ['titulo' => 'Sapiens', 'autor' => 'Yuval Noah Harari', 'categoria_id' => 4, 'anio' => 2011, 'isbn' => '978-0062316097', 'stock' => 8, 'descripcion' => 'De animales a dioses: Breve historia de la humanidad'],
            ['titulo' => 'El arte de la guerra', 'autor' => 'Sun Tzu', 'categoria_id' => 7, 'anio' => -500, 'isbn' => '978-1599869773', 'stock' => 5, 'descripcion' => 'Tratado militar chino clásico'],
            ['titulo' => 'Steve Jobs', 'autor' => 'Walter Isaacson', 'categoria_id' => 8, 'anio' => 2011, 'isbn' => '978-1451648539', 'stock' => 4, 'descripcion' => 'Biografía del cofundador de Apple'],
            ['titulo' => 'El principito', 'autor' => 'Antoine de Saint-Exupéry', 'categoria_id' => 9, 'anio' => 1943, 'isbn' => '978-0156012195', 'stock' => 10, 'descripcion' => 'Cuento filosófico para niños y adultos'],
            ['titulo' => 'Clean Code', 'autor' => 'Robert C. Martin', 'categoria_id' => 5, 'anio' => 2008, 'isbn' => '978-0132350884', 'stock' => 6, 'descripcion' => 'Manual de estilo para el desarrollo ágil de software'],
            ['titulo' => 'La Odisea', 'autor' => 'Homero', 'categoria_id' => 1, 'anio' => -800, 'isbn' => '978-0140268867', 'stock' => 3, 'descripcion' => 'Poema épico griego'],
            ['titulo' => 'El retrato de Dorian Gray', 'autor' => 'Oscar Wilde', 'categoria_id' => 1, 'anio' => 1890, 'isbn' => '978-0141439570', 'stock' => 5, 'descripcion' => 'Novela filosófica sobre la vanidad'],
            ['titulo' => 'Historia del arte', 'autor' => 'E.H. Gombrich', 'categoria_id' => 6, 'anio' => 1950, 'isbn' => '978-0714832470', 'stock' => 4, 'descripcion' => 'Introducción completa a la historia del arte'],
            ['titulo' => 'Veinte poemas de amor', 'autor' => 'Pablo Neruda', 'categoria_id' => 10, 'anio' => 1924, 'isbn' => '978-0140187700', 'stock' => 8, 'descripcion' => 'Colección de poemas románticos'],
            ['titulo' => 'Así habló Zaratustra', 'autor' => 'Friedrich Nietzsche', 'categoria_id' => 7, 'anio' => 1883, 'isbn' => '978-0140441185', 'stock' => 3, 'descripcion' => 'Obra filosófica fundamental'],
            ['titulo' => 'La República', 'autor' => 'Platón', 'categoria_id' => 7, 'anio' => -380, 'isbn' => '978-0140449143', 'stock' => 4, 'descripcion' => 'Diálogo sobre la justicia y el estado ideal'],
            ['titulo' => 'El gen egoísta', 'autor' => 'Richard Dawkins', 'categoria_id' => 3, 'anio' => 1976, 'isbn' => '978-0198788607', 'stock' => 5, 'descripcion' => 'Perspectiva centrada en el gen de la evolución'],
            ['titulo' => 'Educated', 'autor' => 'Tara Westover', 'categoria_id' => 8, 'anio' => 2018, 'isbn' => '978-0399590504', 'stock' => 6, 'descripcion' => 'Memorias sobre educación y familia'],
            ['titulo' => 'El código Da Vinci', 'autor' => 'Dan Brown', 'categoria_id' => 1, 'anio' => 2003, 'isbn' => '978-0307474278', 'stock' => 9, 'descripcion' => 'Thriller de misterio'],
            ['titulo' => 'Homo Deus', 'autor' => 'Yuval Noah Harari', 'categoria_id' => 2, 'anio' => 2015, 'isbn' => '978-0062464316', 'stock' => 7, 'descripcion' => 'Breve historia del mañana'],
        ];

        foreach ($libros as $libro) {
            Libro::create($libro);
        }
    }
}
