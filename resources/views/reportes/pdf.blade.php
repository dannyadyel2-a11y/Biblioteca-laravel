<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Reporte de Biblioteca</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { bg-color: #f2f2f2; }
        h1, h2 { color: #333; }
        .header { text-align: center; margin-bottom: 30px; }
        .section { margin-bottom: 30px; }
        .retrasado { color: red; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Reporte General del Sistema de Biblioteca</h1>
        <p>Fecha de generación: {{ date('d/m/Y H:i') }}</p>
    </div>

    <div class="section">
        <h2>Libros Más Prestados</h2>
        <table>
            <thead>
                <tr>
                    <th>Libro</th>
                    <th>Autor</th>
                    <th>Total Préstamos</th>
                </tr>
            </thead>
            <tbody>
                @foreach($librosMasPrestados as $item)
                    <tr>
                        <td>{{ $item->libro->titulo }}</td>
                        <td>{{ $item->libro->autor }}</td>
                        <td>{{ $item->total }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Usuarios Más Activos</h2>
        <table>
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Email</th>
                    <th>Total Préstamos</th>
                </tr>
            </thead>
            <tbody>
                @foreach($usuariosMasActivos as $item)
                    <tr>
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->user->email }}</td>
                        <td>{{ $item->total }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2>Préstamos Activos</h2>
        <table>
            <thead>
                <tr>
                    <th>Libro</th>
                    <th>Usuario</th>
                    <th>Fecha Préstamo</th>
                    <th>Fecha Devolución</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prestamosActivos as $prestamo)
                    <tr>
                        <td>{{ $prestamo->libro->titulo }}</td>
                        <td>{{ $prestamo->user->name }}</td>
                        <td>{{ $prestamo->fecha_prestamo->format('d/m/Y') }}</td>
                        <td>{{ $prestamo->fecha_devolucion->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="section">
        <h2 class="retrasado">Préstamos Retrasados</h2>
        <table>
            <thead>
                <tr>
                    <th>Libro</th>
                    <th>Usuario</th>
                    <th>Fecha Devolución</th>
                    <th>Días de Retraso</th>
                </tr>
            </thead>
            <tbody>
                @foreach($prestamosRetrasados as $prestamo)
                    <tr>
                        <td>{{ $prestamo->libro->titulo }}</td>
                        <td>{{ $prestamo->user->name }}</td>
                        <td>{{ $prestamo->fecha_devolucion->format('d/m/Y') }}</td>
                        <td class="retrasado">
                            {{ now()->diffInDays($prestamo->fecha_devolucion) }} días
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>
