<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        console.log("jQuery está funcionando");
    });
</script>
<div class="container">
    <div class="page-inner">
        <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row pt-2 pb-4">
            <div>
                <h3 class="fw-bold mb-3">Dashboard</h3>
            </div>
            <div class="ms-md-auto py-2 py-md-0">
                <div class="form-group">
                    <input type="date" class="form-control" id="fechaSeleccionada" value="<?php echo date('Y-m-d'); ?>">
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Variables para almacenar las instancias de las gráficas
    let graficaVisitantesSemana = null;
    let graficaVisitantesHora = null;
    let graficaTiposVisita = null;
    let graficaMotivosVisita = null;

    // Función para formatear la fecha
    function formatDate(date) {
        const options = { day: 'numeric', month: 'short' };
        return new Date(date).toLocaleDateString('es-ES', options);
    }

    // Función para obtener los datos de la semana
    function getWeekDates(date) {
        const selectedDate = new Date(date);
        const dayOfWeek = selectedDate.getDay();
        const startDate = new Date(selectedDate);
        startDate.setDate(selectedDate.getDate() - dayOfWeek + (dayOfWeek === 0 ? -6 : 1)); // Ajuste para que la semana empiece en lunes
        
        const weekDates = [];
        const weekLabels = [];
        
        for (let i = 0; i < 7; i++) {
            const currentDate = new Date(startDate);
            currentDate.setDate(startDate.getDate() + i);
            weekDates.push(currentDate.toISOString().split('T')[0]);
            weekLabels.push(formatDate(currentDate));
        }
        
        return { dates: weekDates, labels: weekLabels };
    }

    // Función para destruir gráficas existentes
    function destroyCharts() {
        if (graficaVisitantesSemana) graficaVisitantesSemana.destroy();
        if (graficaVisitantesHora) graficaVisitantesHora.destroy();
        if (graficaTiposVisita) graficaTiposVisita.destroy();
        if (graficaMotivosVisita) graficaMotivosVisita.destroy();
    }

    // Función para cargar los datos del dashboard
    function cargarDatosDashboard(fecha) {
        // Realizar una solicitud AJAX para obtener los datos
        $.ajax({
            url: 'obtener_datos_dashboard.php',
            method: 'POST',
            data: { fecha: fecha },
            dataType: 'json',
            success: function(response) {
                // Actualizar las cards
                $('#totalVisitantes').text(response.totalVisitantes);
                $('#visitantesPlanta').text(response.visitantesPlanta);
                $('#salidasSinRegistrar').text(response.salidasSinRegistrar);
                $('#idsRetenidas').text(response.idsRetenidas);
                
                // Destruir gráficas anteriores
                destroyCharts();
                
                // Crear gráfica de visitantes por semana
                const ctxSemana = document.getElementById('graficaVisitantesSemana').getContext('2d');
                graficaVisitantesSemana = new Chart(ctxSemana, {
                    type: 'line',
                    data: {
                        labels: response.semanaLabels,
                        datasets: [{
                            label: 'Visitantes',
                            data: response.visitantesSemana,
                            backgroundColor: 'rgba(29, 122, 243, 0.1)',
                            borderColor: '#1d7af3',
                            borderWidth: 2,
                            pointBackgroundColor: '#1d7af3',
                            pointRadius: 4,
                            tension: 0.1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        },
                        plugins: {
                            tooltip: {
                                enabled: true, // Habilitar tooltips
                                mode: 'index', // Mostrar tooltip en el índice
                                intersect: false // No requiere intersección con el punto
                            }
                        }
                    }
                });
                
                // Crear gráfica de visitantes por hora
                const ctxHora = document.getElementById('graficaVisitantesHora').getContext('2d');
                graficaVisitantesHora = new Chart(ctxHora, {
                    type: 'line',
                    data: {
                        labels: response.horasLabels,
                        datasets: [{
                            label: 'Visitantes en planta',
                            data: response.visitantesHora,
                            backgroundColor: 'rgba(113, 106, 202, 0.1)',
                            borderColor: '#716aca',
                            borderWidth: 2,
                            pointBackgroundColor: '#716aca',
                            pointRadius: 4,
                            tension: 0.1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        },
                        plugins: {
                            tooltip: {
                                enabled: true,
                                mode: 'index',
                                intersect: false
                            }
                        }
                    }
                });
                
                // Crear gráfica de tipos de visita
                const ctxTipos = document.getElementById('graficaTiposVisita').getContext('2d');
                graficaTiposVisita = new Chart(ctxTipos, {
                    type: 'bar',
                    data: {
                        labels: ['Prov. Sup.', 'Pers.', 'Entre.', 'Cliente', 'Otros'],
                        datasets: [{
                            label: 'Tipos de visita',
                            data: response.tiposVisita,
                            backgroundColor: [
                                'rgba(29, 122, 243, 0.7)',
                                'rgba(113, 106, 202, 0.7)',
                                'rgba(243, 84, 93, 0.7)',
                                'rgba(253, 175, 75, 0.7)',
                                'rgba(89, 208, 93, 0.7)'
                            ],
                            borderColor: [
                                '#1d7af3',
                                '#716aca',
                                '#f3545d',
                                '#fdaf4b',
                                '#59d05d'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        },
                        plugins: {
                            tooltip: {
                                enabled: true,
                                mode: 'index',
                                intersect: false
                            }
                        }
                    }
                });
                
                // Crear gráfica de motivos de visita
                const ctxMotivos = document.getElementById('graficaMotivosVisita').getContext('2d');
                graficaMotivosVisita = new Chart(ctxMotivos, {
                    type: 'bar',
                    data: {
                        labels: ['Cotizar y retrabajo', 'Realiza un trabajo', 'Entregar material', 'Firma de facturas'],
                        datasets: [{
                            label: 'Motivos de visita',
                            data: response.motivosVisita,
                            backgroundColor: [
                                'rgba(29, 122, 243, 0.7)',
                                'rgba(113, 106, 202, 0.7)',
                                'rgba(243, 84, 93, 0.7)',
                                'rgba(253, 175, 75, 0.7)'
                            ],
                            borderColor: [
                                '#1d7af3',
                                '#716aca',
                                '#f3545d',
                                '#fdaf4b'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        },
                        plugins: {
                            tooltip: {
                                enabled: true,
                                mode: 'index',
                                intersect: false
                            }
                        }
                    }
                });
            },
            error: function(xhr, status, error) {
                console.error('Error al cargar los datos:', error);
            }
        });
    }

    // Cargar datos al iniciar la página
    $(document).ready(function() {
        const fechaHoy = $('#fechaSeleccionada').val();
        cargarDatosDashboard(fechaHoy);
        
        // Manejar el cambio de fecha
        $('#fechaSeleccionada').change(function() {
            const fechaSeleccionada = $(this).val();
            cargarDatosDashboard(fechaSeleccionada);
        });
    });
</script>
