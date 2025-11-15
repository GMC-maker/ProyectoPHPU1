<?php
// PHP incluye el header.html que tiene la apertura de <html> y <body>
include_once("header.html");
?>

        <!-- ----- CONTENIDO ESPECÍFICO DE ESTA PÁGINA ----- -->
        <div class="row justify-content-center mt-4">
            <div class="col-lg-10">
                <div class="card shadow">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3>Listado de Estudiantes</h3>
                        <button class="btn btn-success" id="btn-recargar"><i class="bi bi-arrow-clockwise"></i> Recargar</button>
                    </div>
                    <div class="card-body">
                        <div id="mensaje-respuesta" class="mt-3"></div>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <!-- CORREGIDO: Cabeceras de tabla -->
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Apellido</th>
                                        <th>Nombre</th>
                                        <th>Email</th>
                                        <th>Teléfono</th>
                                        <th>Activo</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="tabla-estudiantes-body">
                                    <!-- Los datos se cargarán aquí con JS -->
                                    <tr><td colspan="7">Cargando...</td></tr>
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
        const tbody = document.getElementById('tabla-estudiantes-body');
        const mensajeDiv = document.getElementById('mensaje-respuesta');

        // --- Función para Cargar Estudiantes ---
        function cargarEstudiantes() {
            tbody.innerHTML = '<tr><td colspan="7">Cargando...</td></tr>';
            mensajeDiv.innerHTML = '';

            fetch('php/get_students.php')
                .then(response => response.json())
                .then(data => {
                    tbody.innerHTML = ''; // Limpiar 'Cargando...'
                    if (data.ok && data.datos.length > 0) {
                        data.datos.forEach(student => {
                            // CORREGIDO: Usamos 'is_active' en lugar de 'access'
                            const accessHTML = student.is_active == 1 
                                ? '<span class="text-success" title="Activo"><i class="bi bi-check-circle-fill"></i></span>' 
                                : '<span class="text-danger" title="Inactivo"><i class="bi bi-x-circle-fill"></i></span>';

                            // Creamos la fila
                            // CORREGIDO: Usamos id_student y tel
                            const tr = document.createElement('tr');
                            tr.innerHTML = `
                                <td>${student.id_student}</td>
                                <td>${student.surname}</td>
                                <td>${student.name}</td>
                                <td>${student.email}</td>
                                <td>${student.tel}</td>
                                <td>${accessHTML}</td>
                                <td>
                                    <!-- Lógica de Redirección a edit_student.php (CORREGIDO: id_student) -->
                                    <a href="edit_student.php?id=${student.id_student}" class="btn btn-warning btn-sm btn-accion" title="Editar">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    
                                    <!-- Lógica de Borrado (llama a delete_student.php) (CORREGIDO: id_student) -->
                                    <button class="btn btn-danger btn-sm btn-accion btn-delete" data-id="${student.id_student}" data-name="${student.name} ${student.surname}" title="Eliminar">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            `;
                            tbody.appendChild(tr);
                        });
                    } else if (data.ok) {
                        tbody.innerHTML = '<tr><td colspan="7">No hay estudiantes registrados.</td></tr>';
                    } else {
                        tbody.innerHTML = `<tr><td colspan="7">Error: ${data.mensaje}</td></tr>`;
                    }
                })
                .catch(error => {
                    console.error('Error en fetch:', error);
                    tbody.innerHTML = `<tr><td colspan="7">Error de conexión. Revisa la consola.</td></tr>`;
                });
        }

        // --- Lógica para Borrar (Delegación de eventos) ---
        tbody.addEventListener('click', function(event) {
            // Buscamos si el clic fue en un botón de borrar
            const deleteButton = event.target.closest('.btn-delete');
            
            if (deleteButton) {
                const studentId = deleteButton.getAttribute('data-id');
                const studentName = deleteButton.getAttribute('data-name');
                
                // Usamos un modal de Bootstrap si existe, sino confirm
                if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                    // (Lógica de modal avanzada omitida por simplicidad, usamos confirm)
                    if (!confirm(`¿Estás seguro de que quieres eliminar a ${studentName} (ID: ${studentId})?`)) {
                        return;
                    }
                } else {
                    if (!confirm(`¿Estás seguro de que quieres eliminar a ${studentName} (ID: ${studentId})?`)) {
                        return;
                    }
                }
                
                // Usamos FormData para enviar el ID por POST
                const formData = new FormData();
                formData.append('id', studentId); // delete_student.php espera 'id'

                fetch('php/delete_student.php', {
                    method: 'POST',
                    body: formData
                })
                .then(response => response.json())
                .then(data => {
                    if (data.ok) {
                        mensajeDiv.innerHTML = `<div class="alert alert-success">${data.mensaje}</div>`;
                        cargarEstudiantes(); // Recargamos la lista
                    } else {
                        mensajeDiv.innerHTML = `<div class="alert alert-danger">${data.mensaje}</div>`;
                    }
                    // Ocultar mensaje después de 3 segundos
                    setTimeout(() => mensajeDiv.innerHTML = '', 3000);
                })
                .catch(error => {
                    console.error('Error en fetch (delete):', error);
                    mensajeDiv.innerHTML = `<div class="alert alert-danger">Error de conexión al borrar.</div>`;
                });
            }
        });

        // --- Carga inicial y botón de recargar ---
        document.getElementById('btn-recargar').addEventListener('click', cargarEstudiantes);
        document.addEventListener('DOMContentLoaded', cargarEstudiantes); // Cargar al abrir la página

    </script>

<?php
// PHP incluye el footer.html que tiene el cierre de </body> y </html>
include_once("footer.html");
?>