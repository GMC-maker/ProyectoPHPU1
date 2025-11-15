<?php
include_once("header.html");
?>

        <!-- ----- CONTENIDO ESPECÍFICO DE ESTA PÁGINA ----- -->
        <div class="row justify-content-center mt-4">
            <div class="col-lg-6">
                <div class="card shadow">
                    <div class="card-header">
                        <h3>Alta de Nuevo Estudiante</h3>
                    </div>
                    <div class="card-body">
                        <!-- Formulario de Alta - CORREGIDO con nuevos campos -->
                        <form id="form-alta-student">
                            <div class="mb-3">
                                <label for="dni" class="form-label">DNI</label>
                                <input type="text" class="form-control" id="dni" name="dni" required>
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">Nombre</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="surname" class="form-label">Apellido</label>
                                <input type="text" class="form-control" id="surname" name="surname" required>
                            </div>
                             <div class="mb-3">
                                <label for="bdate" class="form-label">Fecha de Nacimiento</label>
                                <input type="date" class="form-control" id="bdate" name="bdate" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                            </div>
                            <div class="mb-3">
                                <label for="tel" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" id="tel" name="tel">
                            </div>
                           
                            <div class="mb-3">
                                <label for="id_access" class="form-label">Nivel de Acceso</label>
                                <select class="form-select" id="id_access" name="id_access" required>
                                    <option value="">Cargando...</option>
                                    <!-- Opciones de API -->
                                </select>
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active" checked>
                                <label class="form-check-label" for="is_active">Activo</label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Dar de Alta</button>
                        </form>
                        
                        <!-- Contenedor para mensajes (éxito o error) -->
                        <div id="mensaje-respuesta" class="mt-3"></div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ----- FIN DE CONTENIDO ESPECÍFICO ----- -->

    <!-- NOTA: El </div> container-fluid se cierra en footer.html -->
    <!-- NOTA: El JS de Bootstrap se carga en footer.html -->

    <!-- Nuestro JS para esta página (Debe ir ANTES de incluir el footer) -->
    <script>
        // --- Cargar el dropdown de Niveles de Acceso ---
        document.addEventListener('DOMContentLoaded', () => {
            const selectAccess = document.getElementById('id_access');
            fetch('php/get_access_levels.php')
                .then(response => response.json())
                .then(data => {
                    if (data.ok) {
                        selectAccess.innerHTML = '<option value="" selected disabled>Selecciona un nivel...</option>';
                        data.datos.forEach(level => {
                            selectAccess.innerHTML += `<option value="${level.id_access}">${level.name}</option>`;
                        });
                    } else {
                        selectAccess.innerHTML = '<option value="">Error al cargar niveles</option>';
                    }
                });
        });

        // --- Manejar el envío del formulario ---
        document.getElementById('form-alta-student').addEventListener('submit', function(event) {
            event.preventDefault(); // Evitamos que el formulario se envíe de forma tradicional
            
            const mensajeDiv = document.getElementById('mensaje-respuesta');
            mensajeDiv.innerHTML = ''; // Limpiamos mensajes anteriores

            // 1. Recoger datos del formulario (CORREGIDO)
            const studentData = {
                dni: document.getElementById('dni').value,
                name: document.getElementById('name').value,
                surname: document.getElementById('surname').value,
                bdate: document.getElementById('bdate').value,
                email: document.getElementById('email').value,
                tel: document.getElementById('tel').value, // 'tel' en lugar de 'phone'
                id_access: document.getElementById('id_access').value,
                is_active: document.getElementById('is_active').checked ? 1 : 0
            };

            // 2. Preparar datos para enviar (FormData)
            const formData = new FormData();
            formData.append('student', JSON.stringify(studentData)); // Convertimos el objeto a JSON string

            // 3. Enviar con Fetch a la API
            fetch('php/create_student.php', {
                method: 'POST',
                body: formData 
            })
            .then(response => response.json())
            .then(data => {
                // 4. Mostrar respuesta
                if (data.ok) {
                    mensajeDiv.innerHTML = `<div class="alert alert-success">${data.mensaje} (ID: ${data.datos.id_creado})</div>`;
                    // Limpiamos el formulario
                    event.target.reset(); 
                    document.getElementById('id_access').selectedIndex = 0; // Resetear select
                } else {
                    mensajeDiv.innerHTML = `<div class="alert alert-danger">${data.mensaje}</div>`;
                }
            })
            .catch(error => {
                console.error('Error en fetch:', error);
                mensajeDiv.innerHTML = `<div class="alert alert-danger">Error de conexión. Revisa la consola.</div>`;
            });
        });
    </script>

<?php
include_once("footer.html");
?>