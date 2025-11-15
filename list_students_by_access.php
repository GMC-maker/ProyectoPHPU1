<?php
// PHP incluye el header.html que tiene la apertura de <html> y <body>
include_once("header.html");
?>

        <!-- ----- CONTENIDO ESPECÍFICO DE ESTA PÁGINA ----- -->
        <div class="row justify-content-center mt-4">
            <div class="col-lg-10">
                <div class="card shadow">
                    <div class="card-header">
                        <h3>Filtrar Estudiantes por Acceso</h3>
                    </div>
                    <div class="card-body">
                        <!-- Formulario de Filtro -->
                        <div class="mb-3">
                            <label for="select-access" class="form-label">Mostrar estudiantes:</label>
                            <select class="form-select" id="select-access">
                                <option value="" selected disabled>Selecciona un estado...</option>
                                <option value="1">Activos</option>
                                <option value="0">Inactivos</option>
                            </select>
                        </div>
                        
                        <hr>
                        
                        <!-- Resultados -->
                        <h4 id="results-title" style="display:none;">Resultados</h4>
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
                                    <tr><td colspan="6">Selecciona un estado para filtrar.</td></tr>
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
        const select = document.getElementById('select-access');
        const tbody = document.getElementById('tabla-resultados-body');
        const resultsTitle = document.getElementById('results-title');

        select.addEventListener('change', function() {
            const accessStatus = select.value;

            if (accessStatus === "") return;

            tbody.innerHTML = '<tr><td colspan="6">Cargando...</td></tr>';
            resultsTitle.style.display = 'block';
            resultsTitle.innerText = `Resultados para: ${accessStatus == 1 ? 'Activos' : 'Inactivos'}`;

            // Llamamos a la API de filtro
            // API endpoint se llama 'get_students_by_access.php' y espera ?access=...
            fetch(`php/get_students_by_access.php?access=${accessStatus}`)
                .then(response => response.json())
                .then(data => {
                    tbody.innerHTML = ''; // Limpiar 'Cargando...'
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
                        tbody.innerHTML = `<tr><td colspan="6">No se encontraron estudiantes con ese estado.</td></tr>`;
                    } else {
                        tbody.innerHTML = `<tr><td colspan="6">Error: ${data.mensaje}</td></tr>`;
                    }
                })
                .catch(error => {
                    console.error('Error en fetch (filter):', error);
                    tbody.innerHTML = `<tr><td colspan="6">Error de conexión.</td></tr>`;
                });
        });

    </script>

<?php
// PHP incluye el footer.html que tiene el cierre de </body> y </html>
include_once("footer.html");
?>