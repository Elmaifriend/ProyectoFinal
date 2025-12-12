<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor IoT - Raspberry Pi Pico</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { background-color: #f3f4f6; }
    </style>
</head>
<body class="text-gray-800">

    <div class="max-w-6xl mx-auto p-6">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-3xl font-bold text-indigo-600">Monitor de Temperatura</h1>
                <p class="text-gray-500">Raspberry Pi Pico W Dashboard</p>
            </div>
            <button onclick="triggerAlarm()" 
                    id="alarmBtn"
                    class="bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-6 rounded-lg shadow-lg transition transform active:scale-95 flex items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                ACTIVAR ALARMA
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-orange-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 uppercase font-semibold">Temperatura Actual</p>
                        <h2 class="text-4xl font-bold mt-2" id="tempDisplay">-- °C</h2>
                    </div>
                    <div class="p-3 bg-orange-100 rounded-full text-orange-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 016.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.879 16.121A3 3 0 1012.015 11L11 14H9c0 .768.293 1.536.879 2.121z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-500 uppercase font-semibold">Humedad Actual</p>
                        <h2 class="text-4xl font-bold mt-2" id="humDisplay">-- %</h2>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-full text-blue-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6">
            <h3 class="text-lg font-bold text-gray-700 mb-4">Historial en Tiempo Real</h3>
            <div class="relative h-80 w-full">
                <canvas id="sensorChart"></canvas>
            </div>
        </div>
    </div>

    <script>
        // Configuración Inicial de la Gráfica
        const ctx = document.getElementById('sensorChart').getContext('2d');
        const sensorChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: [],
                datasets: [
                    {
                        label: 'Temperatura (°C)',
                        data: [],
                        borderColor: 'rgb(249, 115, 22)', // Orange-500
                        backgroundColor: 'rgba(249, 115, 22, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Humedad (%)',
                        data: [],
                        borderColor: 'rgb(59, 130, 246)', // Blue-500
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: false, // Desactivar animación para actualizaciones suaves
                scales: {
                    y: { beginAtZero: false }
                }
            }
        });

        // Función para actualizar datos (Polling Frontend)
        async function updateData() {
            try {
                const response = await fetch('/api/dashboard-stats');
                const data = await response.json();

                // Actualizar Textos
                document.getElementById('tempDisplay').innerText = data.current_temp + ' °C';
                document.getElementById('humDisplay').innerText = data.current_hum + ' %';

                // Actualizar Gráfica
                sensorChart.data.labels = data.labels;
                sensorChart.data.datasets[0].data = data.temp_data;
                sensorChart.data.datasets[1].data = data.hum_data;
                sensorChart.update();

            } catch (error) {
                console.error("Error fetching stats:", error);
            }
        }

        // Función para el botón de Alarma
        async function triggerAlarm() {
            const btn = document.getElementById('alarmBtn');
            const originalText = btn.innerHTML;
            
            // Feedback visual
            btn.innerHTML = 'ENVIANDO...';
            btn.disabled = true;
            btn.classList.add('opacity-50');

            try {
                await fetch('/api/manual-alarm', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' }
                });
                alert('Comando de alarma enviado a la cola.');
            } catch (error) {
                alert('Error enviando comando');
            } finally {
                // Restaurar botón
                btn.innerHTML = originalText;
                btn.disabled = false;
                btn.classList.remove('opacity-50');
            }
        }

        // Iniciar Polling cada 200 milisegundos
        setInterval(updateData, 200);
        updateData(); // Primera llamada inmediata
    </script>
</body>
</html>