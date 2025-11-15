<?php
// PHP incluye el header.html que tiene la apertura de <html> y <body>
include_once("header.html");
?>

        <!-- ----- CONTENIDO ESPECÍFICO DE ESTA PÁGINA ----- -->
        <div class="row justify-content-center mt-4">
            <div class="col-lg-6">
                <div class="card shadow">
                    <div class="card-header">
                        <h3>Editar Estudiante</h3>
                    </div>
                    <div class="card-body">
                        <!-- Mensajes de carga/error -->
                        <div id="mensaje-respuesta" class="mt-3"></div>
                        
                        <!-- Formulario de Edición (inicialmente oculto) -->
                        <!-- CORREGIDO: con todos los campos -->
                        <form id="form-edit-student" style="display:none;">
                            <!-- Campo oculto para el ID -->
                            <input type="hidden" id="id_student" name="id_student">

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
                                <input type="checkbox" class="form-check-input" id="is_active" name="is_active">
                                <label class="form-check-label" for="is_active">Acceso Activo</label>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">Actualizar Datos</button>
                            <a href="list_students.php" class="btn btn-secondary">Cancelar</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- ----- FIN DE CONTENIDO ESPECÍFICO ----- -->

    <!-- NOTA: El </div> container-fluid se cierra en footer.html -->
    <!-- NOTA: El JS de Bootstrap se carga en footer.html -->

    <!-- Nuestro JS para esta página (Debe ir ANTES de incluir el footer) -->
    <script>
        const mensajeDiv = document.getElementById('mensaje-respuesta');
        const form = document.getElementById('form-edit-student');
        const selectAccess = document.getElementById('id_access');

        // --- 1. Obtener el ID de la URL ---
        const urlParams = new URLSearchParams(window.location.search);
        const studentId = urlParams.get('id');

        // --- 2. Cargar Niveles de Acceso (Dropdown) ---
        function cargarNivelesAcceso() {
            return fetch('php/get_access_levels.php')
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
        }

        // --- 3. Cargar datos del estudiante al iniciar ---
        document.addEventListener('DOMContentLoaded', () => {
            if (!studentId) {
                mensajeDiv.innerHTML = '<div class="alert alert-danger">No se especificó un ID de estudiante.</div>';
                return;
            }
            
            mensajeDiv.innerHTML = '<div class="alert alert-info">Cargando datos...</div>';

            // Cargamos el dropdown Y los datos del estudiante en paralelo
            Promise.all([
                cargarNivelesAcceso(),
                fetch(`php/get_student_details.php?id=${studentId}`).then(res => res.json())
            ])
            .then(([nivelesResponse, studentResponse]) => {
                // studentResponse es la variable 'data' de la carga de estudiante
                if (studentResponse.ok) {
                    const studentData = studentResponse.datos;
                    // Rellenamos el formulario con los datos
                    document.getElementById('id_student').value = studentData.id_student;
                    document.getElementById('dni').value = studentData.dni;
                    document.getElementById('name').value = studentData.name;
                    document.getElementById('surname').value = studentData.surname;
                    document.getElementById('bdate').value = studentData.bdate;
                    document.getElementById('email').value = studentData.email;
                    document.getElementById('tel').value = studentData.tel;
                    // Seleccionamos el nivel de acceso correcto
                    selectAccess.value = studentData.id_access;
                    // Marcamos el checkbox si is_active es 1
                    document.getElementById('is_active').checked = (studentData.is_active == 1);
                    
                    // Mostramos el formulario y limpiamos el mensaje
                    form.style.display = 'block';
                    mensajeDiv.innerHTML = '';
                } else {
                    mensajeDiv.innerHTML = `<div class="alert alert-danger">${studentResponse.mensaje}</div>`;
                }
            })
            .catch(error => {
                console.error('Error en fetch (get details):', error);
                mensajeDiv.innerHTML = `<div class="alert alert-danger">Error de conexión.</div>`;
            });
        });

        // --- 4. Manejar el envío (actualización) ---
        form.addEventListener('submit', function(event) {
            event.preventDefault();
            
            // Recogemos los datos actualizados (CORREGIDO)
            const updatedStudentData = {
                id_student: document.getElementById('id_student').value,
                dni: document.getElementById('dni').value,
                name: document.getElementById('name').value,
                surname: document.getElementById('surname').value,
                bdate: document.getElementById('bdate').value,
                email: document.getElementById('email').value,
                tel: document.getElementById('tel').value,
                id_access: document.getElementById('id_access').value,
                is_active: document.getElementById('is_active').checked ? 1 : 0 // 1 si está marcado, 0 si no
            };

            // Preparamos FormData
            const formData = new FormData();
            formData.append('student', JSON.stringify(updatedStudentData));

            // Enviamos a la API de actualización
            fetch('php/update_student.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.ok) {
                    mensajeDiv.innerHTML = `<div class="alert alert-success">${data.mensaje}. Redirigiendo al listado...</div>`;
                    // Redirigimos al listado después de 2 segundos
                    setTimeout(() => {
                        window.location.href = 'list_students.php';
                    }, 2000);
                } else {
                    mensajeDiv.innerHTML = `<div class="alert alert-danger">${data.mensaje}</div>`;
                }
            })
            .catch(error => {
                console.error('Error en fetch (update):', error);
                mensajeDiv.innerHTML = `<div class="alert alert-danger">Error de conexión al actualizar.</div>`;
            });
        });

    </script>

<?php
// PHP incluye el footer.html que tiene el cierre de </body> y </html>
include_once("footer.html");
?>