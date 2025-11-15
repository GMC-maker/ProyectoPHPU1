<?php
// PHP incluye el header.html que tiene la apertura de <html> y <body>
include_once("header.html");
?>

        <!-- ----- CONTENIDO ESPECÍFICO DE ESTA PÁGINA ----- -->
        <div class="row justify-content-center mt-4">
            <div class="col-lg-10">
                <div class="card shadow">
                    <div class="card-header">
                        <h3>Búsqueda de Estudiantes</h3>
                    </div>
                    <div class="card-body">
                        <!-- Formulario de Búsqueda -->
                        <form id="form-search">
                            <div class="input-group mb-3">
                                <input type="text" class="form-control" id="search-term" placeholder="Buscar por DNI, nombre, apellido o email..." required>
                                <button class="btn btn-primary" type="submit">
                                    <i class="bi bi-search"></i> Buscar
                                </button>
                            </div>
                        </form>
                        
                        <hr>
                        
                        <!-- Resultados -->
                        <h4>Resultados</h4>
                        <div id="mensaje-respuesta" class="mt-3"></div>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <!-- CORREGIDO: Cabeceras -->
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Apellido</th>
                                        <th>Nombre</th>
                                        <th>Email</th>
                                        <th>Teléfono</th>
                                        <th>Activo</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-resultados-body">
                                    <tr><td colspan="6">Introduce un término y pulsa "Buscar".</td></tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ----- FIN DE CONTENIDO ESPECÍFICO ----- -->

    <!-- NOTA: El </div> container-fluid se cierra en footer.html -->
    <!-- NOTA: El JS de Bootstrap se carga en footer.html -->

    <!-- Nuestro JS para esta página (Debe ir ANTES de incluir el footer) -->
    <script>
        const form = document.getElementById('form-search');
        const tbody = document.getElementById('tabla-resultados-body');
        const mensajeDiv = document.getElementById('mensaje-respuesta');

        form.addEventListener('submit', function(event) {
            event.preventDefault();
            const searchTerm = document.getElementById('search-term').value;

            if (!searchTerm) {
                mensajeDiv.innerHTML = '<div class="alert alert-warning">Escribe algo para buscar.</div>';
                return;
            }

            tbody.innerHTML = '<tr><td colspan="6">Buscando...</td></tr>';
            mensajeDiv.innerHTML = '';

            // Llamamos a la API de búsqueda
            fetch(`php/search_students.php?term=${encodeURIComponent(searchTerm)}`)
                .then(response => response.json())
                .then(data => {
                    tbody.innerHTML = ''; // Limpiar 'Buscando...'
                    if (data.ok && data.datos.length > 0) {
                        data.datos.forEach(student => {
                            // CORREGIDO: is_active
                            const accessHTML = student.is_active == 1 
                                ? '<span class="text-success" title="Activo"><i class="bi bi-check-circle-fill"></i></span>' 
                                : '<span class="text-danger" title="Inactivo"><i class="bi bi-x-circle-fill"></i></span>';
                            
                            // CORREGIDO: id_student, tel
                            const tr = document.createElement('tr');
                            tr.innerHTML = `
                                <td>${student.id_student}</td>
                                <td>${student.surname}</td>
                                <td>${student.name}</td>
                                <td>${student.email}</td>
                                <td>${student.tel}</td>
                                <td>${accessHTML}</td>
                            `;
                            tbody.appendChild(tr);
                        });
                    } else if (data.ok) {
                        tbody.innerHTML = `<tr><td colspan="6">No se encontraron estudiantes que coincidan con "${searchTerm}".</td></tr>`;
                    } else {
                        tbody.innerHTML = `<tr><td colspan="6">Error: ${data.mensaje}</td></tr>`;
                    }
                })
                .catch(error => {
                    console.error('Error en fetch (search):', error);
                    tbody.innerHTML = `<tr><td colspan="6">Error de conexión.</td></tr>`;
                });
        });

    </script>

<?php
// PHP incluye el footer.html que tiene el cierre de </body> y </html>
include_once("footer.html");
?>