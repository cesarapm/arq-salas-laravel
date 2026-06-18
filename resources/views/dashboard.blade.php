<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Indicadores de Gestión de Desempeño</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- PDF.js para lectura de PDF -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.min.js"></script>
    <!-- SheetJS para lectura/escritura EXACTA de Excel -->
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        brand: { 50: '#fdf8f6', 500: '#ea580c', 600: '#ea580c', 700: '#c2410c', 950: '#090503' }
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #090d16; }
        ::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #ea580c; }
        .watermark {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: 0;
            pointer-events: none; opacity: 0.04;
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='350' height='350' viewBox='0 0 350 350'><text x='50%' y='50%' fill='%23ffffff' font-size='12' font-family='Inter, sans-serif' font-weight='bold' text-anchor='middle' transform='rotate(-30 175 175)' opacity='0.8'>ISAURO ROBERTO SALAS CASTILLO</text></svg>");
            background-repeat: repeat;
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 font-sans min-h-screen relative overflow-x-hidden">

    <div class="watermark"></div>

    <!-- APLICACIÓN PRINCIPAL -->
    <div id="main-app">
        <!-- HEADER -->
        <header class="border-b border-slate-900 bg-slate-900/80 backdrop-blur sticky top-0 z-40 no-print">
            <div class="max-w-7xl mx-auto px-4 py-4 flex flex-col md:flex-row justify-between items-center gap-4">
                <div class="flex items-center gap-3">
                    <div class="bg-gradient-to-tr from-brand-500 to-amber-500 p-2.5 rounded-2xl shadow-lg">
                        <i class="fa-solid fa-users-gear text-white text-2xl"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="bg-brand-500/10 text-brand-500 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">Auditoría - {{ $user->name }}</span>
                        </div>
                        <h1 class="text-xl font-black text-white uppercase">INDICADORES DE <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-500 to-amber-400">GESTIÓN</span></h1>
                    </div>
                </div>
                
                <div class="flex items-center gap-2 flex-wrap justify-center md:justify-end w-full md:w-auto">
                    <!-- Selector de Colaborador -->
                    <select id="collaborator-select" onchange="changeCollaborator(this.value)" class="bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs font-semibold text-slate-200"></select>
                    
                    <button onclick="deleteCurrentCollaborator()" id="btn-delete-collab" class="bg-red-500/10 text-red-500 font-bold text-xs px-3 py-2 rounded-xl border border-red-500/30 opacity-50 cursor-not-allowed flex items-center gap-2" disabled><i class="fa-solid fa-trash"></i></button>
                    
                    <button onclick="openNewCollaboratorModal()" id="btn-new-collab" class="bg-brand-500 text-white font-bold text-xs px-3 py-2 rounded-xl flex items-center gap-2"><i class="fa-solid fa-plus"></i> <span class="hidden sm:inline">Nuevo</span></button>

                    <!-- Botón Gestión Usuarios (Solo Admin) -->
                    @if($user->role === 'admin')
                    <button onclick="openUserManager()" id="btn-manage-users" class="bg-indigo-500/20 text-indigo-400 font-bold text-xs px-3 py-2 rounded-xl border border-indigo-500/30 flex items-center gap-2"><i class="fa-solid fa-user-shield"></i> <span class="hidden sm:inline">Usuarios</span></button>
                    <button onclick="openSessionMonitor()" id="btn-sessions" class="bg-cyan-500/20 text-cyan-400 font-bold text-xs px-3 py-2 rounded-xl border border-cyan-500/30 flex items-center gap-2"><i class="fa-solid fa-clock"></i> <span class="hidden sm:inline">Sesiones</span></button>
                    @endif

                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="bg-slate-800 text-slate-300 font-bold text-xs px-3 py-2 rounded-xl border border-slate-700 flex items-center gap-2"><i class="fa-solid fa-right-from-bracket"></i></button>
                    </form>
                </div>
            </div>
            
            <!-- SUB HEADER: Periodos, Evolución y Cargas de Archivos -->
            <div class="border-t border-slate-800/50 bg-slate-900/50">
                <div class="max-w-7xl mx-auto px-4 py-2 flex flex-col sm:flex-row justify-between items-center gap-3">
                    
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-[10px] text-slate-400 font-bold uppercase">Versión / Periodo:</span>
                        <select id="period-select" onchange="changePeriod(this.value)" class="bg-slate-950 border border-slate-800 rounded-lg px-2 py-1.5 text-xs font-bold text-brand-400"></select>
                        
                        <!-- Controladores de Edición de Periodo -->
                          @if($user->role === 'admin')
                        <div class="flex items-center gap-1 bg-slate-900 border border-slate-800 rounded-lg p-0.5">
                            <button onclick="createNewPeriod()" class="p-1.5 text-brand-400 hover:text-brand-300 rounded hover:bg-slate-800 transition" title="Añadir Periodo"><i class="fa-solid fa-plus"></i></button>
                            <button onclick="renamePeriod()" class="p-1.5 text-amber-400 hover:text-amber-300 rounded hover:bg-slate-800 transition" title="Renombrar Periodo Actual"><i class="fa-solid fa-pen"></i></button>
                            <button onclick="deletePeriod()" class="p-1.5 text-red-400 hover:text-red-300 rounded hover:bg-slate-800 transition" title="Eliminar Periodo Actual"><i class="fa-solid fa-trash"></i></button>
                        </div>

                            @endif
                        <!-- Botón para ver Evolución Histórica -->
                        <button onclick="showEvolutionChart()" class="bg-indigo-500/20 text-indigo-400 border border-indigo-500/30 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-indigo-500 hover:text-white transition flex items-center gap-2 sm:ml-2">
                            <i class="fa-solid fa-chart-line"></i> Evolución
                        </button>
                    </div>

                    <!-- Herramientas de Carga de Datos (Sólo Admin) -->
                    <div class="flex items-center gap-2 flex-wrap justify-center sm:justify-end mt-2 sm:mt-0" id="file-upload-container">
                        
                        <!-- Lector de Historial HTML antiguo -->
                        <!-- <input type="file" id="html-import" accept=".html" class="hidden" onchange="processImportFile(event)">
                        <button onclick="document.getElementById('html-import').click()" class="bg-purple-500/10 text-purple-400 border border-purple-500/30 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-purple-500 hover:text-white transition flex items-center gap-2" title="Extraer información y usuarios de una versión pasada de este dashboard">
                            <i class="fa-solid fa-clock-rotate-left"></i> Extraer Datos HTML
                        </button> -->

                        <!-- Botón de Carga de Archivo (PDF/Excel) -->
                        <input type="file" id="file-upload" accept=".pdf, .xlsx, .xls" class="hidden" onchange="processFileUpload(event)">
                        <button onclick="document.getElementById('file-upload').click()" class="bg-emerald-500/10 text-emerald-400 border border-emerald-500/30 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-emerald-500 hover:text-white transition flex items-center gap-2">
                            <i class="fa-solid fa-file-arrow-up"></i> Cargar PDF / Excel
                        </button>
                        
                        <!-- Descargar Plantilla Excel -->
                        <button onclick="downloadExcelTemplate()" class="bg-slate-800 text-slate-300 border border-slate-700 px-3 py-1.5 rounded-lg text-xs font-bold hover:bg-slate-700 transition flex items-center gap-2" title="Descarga una plantilla en Excel para lectura 100% exacta">
                            <i class="fa-solid fa-download"></i> Plantilla Excel
                        </button>
                    </div>
                </div>
            </div>
        </header>

        <main class="max-w-7xl mx-auto px-4 py-6 space-y-6 relative z-10">
            <!-- Ficha Datos -->
            <section class="bg-slate-900/60 border border-slate-900 rounded-2xl p-5 print-card">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-gradient-to-tr from-brand-500 to-amber-500 rounded-2xl flex items-center justify-center text-white text-2xl font-black shadow-lg" id="collab-avatar">--</div>
                        <div>
                            <div class="flex items-center gap-2">
                          

                                <input type="text" id="collab-name" onchange="updateCollabMeta('name', this.value)" class="bg-transparent border-b border-transparent hover:border-slate-700 focus:border-brand-500 focus:outline-none text-xl font-black text-white px-1 py-0.5" value="...">
                                <span class="text-[10px] font-bold px-2 py-0.5 rounded-full" id="collab-final-badge">0% Completado</span>
                            </div>
                            <div class="flex gap-x-4 mt-1.5 text-xs text-slate-400">
                          
                          
                          
                            <span class="flex items-center gap-1"><i class="fa-solid fa-store text-[10px] text-brand-500"></i> <input type="text" id="collab-branch" onchange="updateCollabMeta('branch', this.value)" class="bg-transparent border-b border-transparent focus:border-brand-500 w-24"></span>
                                <span class="flex items-center gap-1"><i class="fa-solid fa-utensils text-[10px] text-brand-500"></i> <input type="text" id="collab-role" onchange="updateCollabMeta('role', this.value)" class="bg-transparent border-b border-transparent focus:border-brand-500 w-24"></span>
                            </div>
                        </div>
                    </div>
                    <!-- Radial Score -->
                    <div class="flex items-center gap-4 bg-slate-950 p-3 rounded-2xl border border-slate-900/60">
                        <div class="relative w-16 h-16 flex items-center justify-center">
                            <svg class="w-full h-full transform -rotate-90">
                                <circle cx="32" cy="32" r="28" stroke="currentColor" stroke-width="5" class="text-slate-800" fill="transparent" />
                                <circle cx="32" cy="32" r="28" stroke="currentColor" stroke-width="5" class="text-brand-500" stroke-dasharray="175.9" stroke-dashoffset="175.9" fill="transparent" id="final-score-circle" />
                            </svg>
                            <span class="absolute text-xs font-black text-white" id="final-score-percent">0%</span>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Puntaje Final</div>
                            <div class="text-lg font-black text-white mt-0.5" id="final-score-fraction">0 / 0</div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Gráficas -->
            <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <div class="lg:col-span-5 bg-slate-900 border border-slate-900 rounded-2xl p-5 shadow-xl">
                    <h3 class="text-sm font-extrabold text-white flex items-center gap-2"><i class="fa-solid fa-chart-pie text-brand-500"></i> Fortaleza Global</h3>
                    <div class="relative h-64 my-4"><canvas id="categoryRadarChart"></canvas></div>
                </div>
                <div class="lg:col-span-7 bg-slate-900 border border-slate-900 rounded-2xl p-5 shadow-xl">
                    <h3 class="text-sm font-extrabold text-white flex items-center gap-2"><i class="fa-solid fa-list-check text-brand-500"></i> Cumplimiento por Bloque</h3>
                    <div class="space-y-4 my-5" id="category-summary-list"></div>
                </div>
            </section>

            <!-- Rúbricas -->
            <section class="space-y-4">
                <div class="flex justify-between items-center border-b border-slate-800 pb-3">
                    <h2 class="text-lg font-black text-white flex items-center gap-2"><i class="fa-solid fa-sliders text-brand-500"></i> Fichas Evaluativas</h2>
                    <div class="flex items-center gap-3">
                        <span id="last-update-time" class="text-[9px] text-slate-500"></span>
                        <button onclick="refreshRubrics()" class="bg-slate-800 text-slate-300 font-bold text-[10px] px-3 py-1.5 rounded-lg border border-slate-700 hover:bg-slate-700 transition"><i class="fa-solid fa-rotate"></i> Actualizar UI</button>
                    </div>
                </div>
                <div class="space-y-4" id="indicators-accordion-container"></div>
            </section>

            <!-- Ficha de Coaching y Desarrollo Profesional -->
            <section class="bg-slate-900 border border-slate-900 rounded-3xl p-6 shadow-xl print-card mt-6">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center border-b border-slate-800 pb-4 mb-5 gap-3">
                    <div>
                        <h3 class="text-base font-extrabold text-white flex items-center gap-2">
                            <i class="fa-solid fa-wand-magic-sparkles text-brand-500 animate-pulse"></i>
                            Ficha de Coaching y Desarrollo Profesional
                        </h3>
                        <p class="text-xs text-slate-400 mt-1">Generado automáticamente bajo una visión de coaching constructivo y empoderamiento del equipo.</p>
                    </div>
                    <button onclick="regenerateCoachingPlan()" class="text-xs bg-slate-800 hover:bg-slate-700 text-slate-300 border border-slate-700 px-3.5 py-2 rounded-xl font-bold transition flex items-center gap-1.5 no-print shadow-md">
                        <i class="fa-solid fa-rotate"></i>
                        <span>Actualizar Diagnóstico</span>
                    </button>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Pilares de Rendimiento (Fortalezas) -->
                    <div class="space-y-3">
                        <span class="text-[11px] font-bold text-emerald-400 uppercase tracking-widest flex items-center gap-2">
                            <i class="fa-solid fa-award text-emerald-400 text-sm"></i>
                            Pilares de Rendimiento
                        </span>
                        <div class="bg-emerald-500/5 border border-emerald-500/20 rounded-2xl p-4 min-h-[160px] shadow-inner" id="coaching-strengths">
                            <p class="text-slate-500 text-xs text-center pt-8">Las áreas de excelencia se mostrarán aquí tras evaluar al colaborador.</p>
                        </div>
                    </div>

                    <!-- Ruta de Crecimiento y Oportunidades -->
                    <div class="space-y-3">
                        <span class="text-[11px] font-bold text-amber-500 uppercase tracking-widest flex items-center gap-2">
                            <i class="fa-solid fa-graduation-cap text-amber-500 text-sm"></i>
                            Ruta de Crecimiento y Oportunidades
                        </span>
                        <div class="bg-amber-500/5 border border-amber-500/20 rounded-2xl p-4 min-h-[160px] shadow-inner" id="coaching-opportunities">
                            <p class="text-slate-500 text-xs text-center pt-8">Las recomendaciones de mejora se generarán automáticamente.</p>
                        </div>
                    </div>
                </div>

                <!-- Área de Compromisos y Acciones (Editable solo Admin) -->
                <div class="mt-6 border-t border-slate-800/80 pt-5 space-y-3">
                    <span class="text-[11px] font-bold text-brand-500 uppercase tracking-widest flex items-center gap-2">
                        <i class="fa-solid fa-handshake text-brand-500 text-sm"></i>
                        Compromiso y Acciones a Tomar
                        @if($user->role !== 'admin')
                        <span class="text-[10px] text-slate-500 font-normal">(Solo lectura)</span>
                        @endif
                    </span>
                    <div class="relative group">
                        <textarea id="coaching-commitment" onchange="updateCollabCommitment(this.value)" rows="4" class="w-full bg-slate-950/60 border border-slate-800/80 hover:border-slate-700 focus:border-brand-500 focus:outline-none rounded-2xl p-4 text-xs font-medium leading-relaxed text-slate-200 placeholder-slate-600 transition-colors shadow-inner" placeholder="Escribe aquí los acuerdos específicos, metas a corto plazo y acciones concretas que el colaborador se compromete a realizar para mejorar su desempeño..."></textarea>
                    </div>
                </div>
            </section>
            
            <div class="mt-12 text-center text-[10px] text-slate-500">Realizado por Webgeoapm</div>
        </main>
    </div>


    <!-- Modal Gestión de Usuarios -->
    <div id="users-modal" class="fixed inset-0 bg-slate-950/90 backdrop-blur z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-slate-900 border border-slate-800 rounded-3xl w-full max-w-3xl max-h-[90vh] flex flex-col shadow-2xl overflow-hidden">
            <div class="p-5 border-b border-slate-800 flex justify-between items-center bg-slate-900">
                <h3 class="text-lg font-black text-white flex items-center gap-2"><i class="fa-solid fa-users text-indigo-400"></i> Gestión de Usuarios</h3>
                <button onclick="closeUserManager()" class="text-slate-400 hover:text-white p-2 bg-slate-800 rounded-xl"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="p-6 flex-1 overflow-y-auto space-y-6">
                <!-- Editor/Creador -->
                <div class="bg-slate-950 border border-slate-800 rounded-2xl p-4" id="user-form-box">
                    <h4 class="text-xs font-bold text-slate-400 uppercase mb-3" id="user-form-title">Crear Nuevo Usuario</h4>
                    <div class="grid grid-cols-2 gap-4">
                        <input type="hidden" id="edit-user-id" value="">
                        <div><label class="text-[10px] text-slate-500">Nombre</label><input type="text" id="u-name" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-xs text-white"></div>
                        <div><label class="text-[10px] text-slate-500">Nickname (Login)</label><input type="text" id="u-nickname" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-xs text-white"></div>
                        <div><label class="text-[10px] text-slate-500">Email (Opcional)</label><input type="email" id="u-email" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-xs text-white"></div>
                        <div>
                            <label class="text-[10px] text-slate-500">Contraseña</label>
                            <div class="relative">
                                <input type="password" id="u-password" placeholder="••••" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 pr-9 text-xs text-white">
                                <button type="button" onclick="toggleUserPasswordVisibility()" class="absolute right-2 top-1/2 -translate-y-1/2 text-slate-500 hover:text-brand-500 transition-colors">
                                    <i id="user-eye-icon" class="fa-solid fa-eye text-sm"></i>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="text-[10px] text-slate-500">Rol</label>
                            <select id="u-role" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-xs text-white">
                                <option value="admin">Administrador (Todo el acceso)</option>
                                <option value="gerente">Gerente (Solo Visual)</option>
                                <option value="auditor" selected>Colaborador (Solo ve lo suyo)</option>
                            </select>
                        </div>
                        <div class="col-span-2">
                            <label class="text-[10px] text-slate-500">Vincular con Perfil (Para Colaboradores)</label>
                            <select id="u-linked" class="w-full bg-slate-900 border border-slate-700 rounded-lg px-3 py-2 text-xs text-white"></select>
                        </div>
                    </div>
                    <div class="mt-4 flex justify-end gap-2">
                        <button onclick="cancelUserEdit()" class="px-3 py-1.5 bg-slate-800 text-slate-300 text-xs rounded-lg hidden" id="btn-cancel-user">Cancelar</button>
                        <button onclick="saveUser()" class="px-4 py-1.5 bg-indigo-500 text-white text-xs font-bold rounded-lg" id="btn-save-user">Guardar Usuario</button>
                    </div>
                </div>
                <!-- Lista -->
                <div>
                    <h4 class="text-xs font-bold text-slate-400 uppercase mb-3">Usuarios Registrados</h4>
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-950 text-slate-500 border-b border-slate-800"><tr><th class="p-2">Nickname / Nombre</th><th class="p-2">Rol</th><th class="p-2">Vinculado a</th><th class="p-2 text-right">Acciones</th></tr></thead>
                        <tbody id="users-table-body" class="divide-y divide-slate-800/50"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Monitor de Sesiones (Solo Admin) -->
    <div id="sessions-modal" class="fixed inset-0 bg-slate-950/90 backdrop-blur z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-slate-900 border border-slate-800 rounded-3xl w-full max-w-5xl max-h-[90vh] flex flex-col shadow-2xl overflow-hidden">
            <div class="p-5 border-b border-slate-800 flex justify-between items-center bg-slate-900">
                <h3 class="text-lg font-black text-white flex items-center gap-2"><i class="fa-solid fa-clock text-cyan-400"></i> Monitor de Sesiones</h3>
                <button onclick="closeSessionMonitor()" class="text-slate-400 hover:text-white p-2 bg-slate-800 rounded-xl"><i class="fa-solid fa-xmark"></i></button>
            </div>
            
            <!-- Tabs -->
            <div class="flex border-b border-slate-800 bg-slate-950/50">
                <button onclick="switchSessionTab('active')" id="tab-active" class="px-6 py-3 text-xs font-bold text-cyan-400 border-b-2 border-cyan-500 bg-slate-900/50">Usuarios Activos</button>
                <button onclick="switchSessionTab('history')" id="tab-history" class="px-6 py-3 text-xs font-bold text-slate-400 hover:text-slate-200 transition">Historial</button>
                <button onclick="switchSessionTab('stats')" id="tab-stats" class="px-6 py-3 text-xs font-bold text-slate-400 hover:text-slate-200 transition">Estadísticas</button>
            </div>

            <div class="p-6 flex-1 overflow-y-auto">
                <!-- Tab: Usuarios Activos -->
                <div id="session-tab-active">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-xs font-bold text-slate-400 uppercase">Usuarios Conectados Ahora</h4>
                        <button onclick="loadActiveSessions()" class="text-xs text-cyan-400 hover:text-cyan-300 flex items-center gap-1">
                            <i class="fa-solid fa-rotate"></i> Actualizar
                        </button>
                    </div>
                    <div id="active-sessions-container" class="space-y-3">
                        <div class="text-center text-slate-500 py-8">Cargando...</div>
                    </div>
                </div>

                <!-- Tab: Historial -->
                <div id="session-tab-history" class="hidden">
                    <div class="flex justify-between items-center mb-4">
                        <h4 class="text-xs font-bold text-slate-400 uppercase">Historial de Sesiones (Últimos 7 días)</h4>
                        <button onclick="loadSessionHistory()" class="text-xs text-cyan-400 hover:text-cyan-300 flex items-center gap-1">
                            <i class="fa-solid fa-rotate"></i> Actualizar
                        </button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-950 text-slate-500 border-b border-slate-800">
                                <tr>
                                    <th class="p-2">Usuario</th>
                                    <th class="p-2">Rol</th>
                                    <th class="p-2">Ingreso</th>
                                    <th class="p-2">Salida</th>
                                    <th class="p-2">Duración</th>
                                    <th class="p-2">Estado</th>
                                </tr>
                            </thead>
                            <tbody id="history-table-body" class="divide-y divide-slate-800/50">
                                <tr><td colspan="6" class="p-4 text-center text-slate-500">Cargando...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab: Estadísticas -->
                <div id="session-tab-stats" class="hidden">
                    <h4 class="text-xs font-bold text-slate-400 uppercase mb-4">Estadísticas de Uso</h4>
                    <div id="stats-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div class="text-center text-slate-500 py-8">Cargando...</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Evolución Histórica -->
    <div id="evolution-modal" class="fixed inset-0 bg-slate-950/90 backdrop-blur z-50 flex items-center justify-center p-4 hidden">
        <div class="bg-slate-900 border border-slate-800 rounded-3xl w-full max-w-4xl flex flex-col shadow-2xl overflow-hidden">
            <div class="p-5 border-b border-slate-800 flex justify-between items-center bg-slate-900">
                <div>
                    <h3 class="text-lg font-black text-white flex items-center gap-2"><i class="fa-solid fa-chart-line text-indigo-400"></i> Evolución del Desempeño</h3>
                    <p class="text-xs text-slate-400 mt-1">Historial de calificaciones por periodo (Semanas/Meses) del colaborador.</p>
                </div>
                <button onclick="document.getElementById('evolution-modal').classList.add('hidden')" class="text-slate-400 hover:text-white p-2 bg-slate-800 rounded-xl transition"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <div class="p-6 relative h-[400px] w-full flex items-center justify-center bg-slate-950/50">
                <canvas id="evolutionChartCanvas"></canvas>
            </div>
        </div>
    </div>

    <!-- Modal: Agregar Nuevo Colaborador -->
    <div id="new-collab-modal" class="fixed inset-0 bg-slate-950/80 backdrop-blur z-50 flex items-center justify-center p-4 hidden no-print">
        <div class="bg-slate-900 border border-slate-800 rounded-3xl w-full max-w-md p-6 shadow-2xl">
            <div class="flex justify-between items-center border-b border-slate-800 pb-3.5 mb-4">
                <h3 class="text-base font-black text-white flex items-center gap-2">
                    <i class="fa-solid fa-user-plus text-brand-500"></i>
                    Registrar Colaborador
                </h3>
                <button onclick="document.getElementById('new-collab-modal').classList.add('hidden')" class="text-slate-400 hover:text-white bg-slate-800 p-2 rounded-xl transition-all">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="space-y-4">
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Nombre</label>
                    <input type="text" id="modal-collab-name" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white" placeholder="Ej. Juan de Dios">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Sucursal</label>
                    <input type="text" id="modal-collab-branch" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white" placeholder="Ej. Calzada Valle">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase mb-1">Puesto</label>
                    <input type="text" id="modal-collab-role" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3 py-2 text-xs text-white" placeholder="Ej. Cocinero A">
                </div>
            </div>

            <div class="flex justify-end gap-2.5 mt-5 pt-3.5 border-t border-slate-800">
                <button onclick="document.getElementById('new-collab-modal').classList.add('hidden')" class="px-4 py-2 bg-slate-800 text-slate-200 text-xs font-bold rounded-xl">Cancelar</button>
                <button onclick="createNewCollaborator()" class="px-4 py-2 bg-brand-500 text-white text-xs font-bold rounded-xl shadow-lg">Registrar</button>
            </div>
        </div>
    </div>

    <script>
        const indicatorBlueprint = [
            { id: "soft_skills", name: "Soft Skills", weight: 20, items: [
                { id: "resolucion_problemas", name: "Resolución de problemas", rubrics: [ { score: 10, label: "Imprevistos sin afectar" }, { score: 7, label: "Resuelve con apoyo" }, { score: 4, label: "Genera demora" }, { score: 1, label: "Genera conflicto" } ]},
                { id: "trabajo_equipo", name: "Trabajo en equipo", rubrics: [ { score: 10, label: "Apoya proactivamente" }, { score: 7, label: "Colabora si se solicita" }, { score: 4, label: "No colabora" }, { score: 1, label: "Se retira del equipo" } ]},
                { id: "gestion_tiempo", name: "Gestión de tiempo", rubrics: [ { score: 10, label: "Cumple tiempos" }, { score: 7, label: "Variaciones ligeras" }, { score: 4, label: "Crea demoras" }, { score: 1, label: "Fuera de tiempo" } ]},
                { id: "adaptabilidad", name: "Adaptabilidad", rubrics: [ { score: 10, label: "Se adapta rápido" }, { score: 7, label: "Tarda en adaptarse" }, { score: 4, label: "Resiste cambios" }, { score: 1, label: "Afecta resultados" } ]},
                { id: "inteligencia_emocional", name: "Inteligencia emocional", rubrics: [ { score: 10, label: "Controla estrés" }, { score: 7, label: "Controla normal" }, { score: 4, label: "Pierde control" }, { score: 1, label: "Reacciona mal" } ]}
            ]},
            { id: "capacidad_trabajo", name: "Capacidad de Trabajo", weight: 20, items: [
                { id: "planificacion", name: "Planificación", rubrics: [ { score: 10, label: "Ordenado" }, { score: 7, label: "Detalles menores" }, { score: 4, label: "Desordenado" }, { score: 1, label: "Sin interés" } ]},
                { id: "disponibilidad", name: "Disponibilidad", rubrics: [ { score: 10, label: "Excelente actitud" }, { score: 7, label: "Bajo aviso" }, { score: 4, label: "Limitada" }, { score: 1, label: "Negativa" } ]},
                { id: "comunicacion", name: "Comunicación", rubrics: [ { score: 10, label: "Asertiva" }, { score: 7, label: "Lo necesario" }, { score: 4, label: "Problemas menores" }, { score: 1, label: "Nula" } ]},
                { id: "adaptacion_entorno", name: "Adaptación al entorno", rubrics: [ { score: 10, label: "Armónica" }, { score: 7, label: "Requiere inducción" }, { score: 4, label: "Dificultades" }, { score: 1, label: "Rechaza colaborar" } ]},
                { id: "habilidades", name: "Habilidades técnicas", rubrics: [ { score: 10, label: "Sobresaliente" }, { score: 7, label: "Pulir velocidad" }, { score: 4, label: "Inseguro" }, { score: 1, label: "Desconoce" } ]},
                { id: "productividad", name: "Productividad", rubrics: [ { score: 10, label: "Muy eficiente" }, { score: 7, label: "Estándar" }, { score: 4, label: "Bajo rendimiento" }, { score: 1, label: "Excesivo retraso" } ]}
            ]},
            { id: "calidad_personal", name: "Calidad Personal", weight: 15, items: [
                { id: "mejora_continua", name: "Mejora continua", rubrics: [ { score: 10, label: "Aplica cambios" }, { score: 7, label: "Acepta recomendaciones" }, { score: 4, label: "Apatía" }, { score: 1, label: "Negativa total" } ]},
                { id: "responsabilidad", name: "Responsabilidad", rubrics: [ { score: 10, label: "Asume responsabilidades" }, { score: 7, label: "Cumple deberes" }, { score: 4, label: "Busca excusas" }, { score: 1, label: "Evade culpas" } ]},
                { id: "actitud_servicio", name: "Actitud de servicio", rubrics: [ { score: 10, label: "Sobresaliente" }, { score: 7, label: "Cordial" }, { score: 4, label: "Desinterés" }, { score: 1, label: "Trato cortante" } ]}
            ]},
            { id: "desempeno_laboral", name: "Desempeño Laboral", weight: 25, items: [
                { id: "puntualidad", name: "Puntualidad", rubrics: [ { score: 10, label: "Asistencia perfecta" }, { score: 7, label: "Retardos ocasionales" }, { score: 4, label: "Retardos recurrentes" }, { score: 1, label: "Faltas" } ]},
                { id: "procedimientos", name: "Procedimientos", rubrics: [ { score: 10, label: "Ejecución perfecta" }, { score: 7, label: "Variaciones leves" }, { score: 4, label: "Omite pasos" }, { score: 1, label: "Ignora estándares" } ]},
                { id: "calidad_servicio", name: "Calidad de servicio", rubrics: [ { score: 10, label: "Servicio impecable" }, { score: 7, label: "Aceptable" }, { score: 4, label: "Inconsistente" }, { score: 1, label: "Deficiente" } ]},
                { id: "conocimiento", name: "Conocimiento", rubrics: [ { score: 10, label: "Dominio absoluto" }, { score: 7, label: "Conocimiento fuerte" }, { score: 4, label: "Requiere supervisión" }, { score: 1, label: "Desconoce" } ]},
                { id: "inocuidad", name: "Inocuidad", rubrics: [ { score: 10, label: "Impecable" }, { score: 7, label: "Descuida rotulado" }, { score: 4, label: "Fallas temp" }, { score: 1, label: "Incumplimiento crítico" } ]}
            ]},
            { id: "imagen_limpieza", name: "Imagen y Limpieza", weight: 20, items: [
                { id: "limpieza_turno", name: "Limpieza turno", rubrics: [ { score: 10, label: "Impecable" }, { score: 7, label: "Aceptable" }, { score: 4, label: "Suciedad" }, { score: 1, label: "Insalubridad" } ]},
                { id: "limpieza_final", name: "Limpieza final", rubrics: [ { score: 10, label: "Cierre perfecto" }, { score: 7, label: "Detalles mínimos" }, { score: 4, label: "Incompleto" }, { score: 1, label: "Abandono" } ]},
                { id: "uniforme", name: "Uniforme", rubrics: [ { score: 10, label: "Pulcro" }, { score: 7, label: "Detalles menores" }, { score: 4, label: "Incompleto" }, { score: 1, label: "Incumple norma" } ]}
            ]}
        ];

        // Inicializar Base de Datos desde API
        let db = { settings: {}, collabs: {} };
        
        async function loadCollaboratorsFromAPI() {
            try {
                const response = await fetch('/collaborators', {
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Convertir array a objeto con id como key
                    db.collabs = {};
                    data.collaborators.forEach(collab => {
                        db.collabs[collab.id] = collab;
                    });
                    return true;
                } else {
                    showStatusToast('Error al cargar colaboradores', 'error');
                    return false;
                }
            } catch (error) {
                console.error('Error loading collaborators:', error);
                showStatusToast('Error de conexión al cargar datos', 'error');
                return false;
            }
        }
        
        // Usuario autenticado desde Laravel
        let activeUser = {
            username: '{{ $user->name }}',
            email: '{{ $user->email }}',
            role: '{{ $user->role }}',
            linkedCollab: '{{ $user->linked_collab_id ?? "" }}'
        };
        
        let activeCollabId = null;
        let activePeriod = 'Semana Actual';
        let radarChartInstance = null;
        let activeAccordionCategory = 'soft_skills'; // Recordar qué categoría del acordeón está abierta

        function saveDB() { 
            // Función obsoleta - ahora se guarda automáticamente vía API
            console.log('saveDB() is deprecated - using API endpoints instead');
        }

        async function initDashboard() {
            // Cargar datos desde el API
            const loaded = await loadCollaboratorsFromAPI();
            
            if (!loaded) {
                showStatusToast('No se pudieron cargar los colaboradores', 'error');
                return;
            }
            
            const keys = Object.keys(db.collabs);
            if(keys.length === 0) {
                // No hay colaboradores, mostrar mensaje
                if (activeUser.role === 'admin') {
                    showStatusToast('No hay colaboradores. Crea uno nuevo.', 'error');
                } else {
                    showStatusToast('No tienes colaboradores asignados', 'error');
                }
                return;
            }
            
            // AUDITOR: solo ve su colaborador asignado (si tiene uno)
            if(activeUser.role === 'auditor' && activeUser.linkedCollab && db.collabs[activeUser.linkedCollab]) {
                activeCollabId = activeUser.linkedCollab;
                document.getElementById('collaborator-select').classList.add('hidden');
                document.getElementById('btn-delete-collab').classList.add('hidden');
                document.getElementById('btn-new-collab').classList.add('hidden');
                const fileContainer = document.getElementById('file-upload-container');
                if(fileContainer) fileContainer.classList.add('hidden');
            }
            // GERENTE: ve TODOS los colaboradores pero sin editar (nunca se limita por linkedCollab)
            else if(activeUser.role === 'gerente') {
                activeCollabId = keys[0];
                // El selector SIEMPRE queda visible para ver todos
                document.getElementById('collaborator-select').classList.remove('hidden');
                document.getElementById('btn-delete-collab').classList.add('hidden');
                document.getElementById('btn-new-collab').classList.add('hidden');
                const fileContainer = document.getElementById('file-upload-container');
                if(fileContainer) fileContainer.classList.add('hidden');
            }
            // ADMIN: ve todos y puede editar
            else {
                activeCollabId = keys[0];
                document.getElementById('collaborator-select').classList.remove('hidden');
            }

            populateCollabSelect();
            loadCollaborator(activeCollabId);
        }

        function populateCollabSelect() {
            const sel = document.getElementById('collaborator-select');
            sel.innerHTML = '';
            Object.values(db.collabs).forEach(c => {
                sel.innerHTML += `<option value="${c.id}">${c.name}</option>`;
            });
            if(db.collabs[activeCollabId]) sel.value = activeCollabId;
        }

        function changeCollaborator(id) {
            activeCollabId = id;
            loadCollaborator(id);
        }

        function loadCollaborator(id) {
            if(!db.collabs[id]) return;
            const c = db.collabs[id];
            
            // Verificación extra en caso de que los elementos HTML no existan
            if(document.getElementById('collab-name')) document.getElementById('collab-name').value = c.name;
            if(document.getElementById('collab-branch')) document.getElementById('collab-branch').value = c.branch || '';
            if(document.getElementById('collab-role')) document.getElementById('collab-role').value = c.role || '';
            if(document.getElementById('collab-avatar')) document.getElementById('collab-avatar').textContent = c.name.substring(0,2).toUpperCase();

            // Deshabilitar inputs si no es admin (auditor y gerente en modo lectura)
            if(activeUser.role !== 'admin') {
                const collabNameInput = document.getElementById('collab-name');
                const collabBranchInput = document.getElementById('collab-branch');
                const collabRoleInput = document.getElementById('collab-role');
                
                if(collabNameInput) {
                    collabNameInput.readOnly = true;
                    collabNameInput.disabled = true;
                    collabNameInput.classList.add('cursor-default', 'opacity-100');
                    collabNameInput.style.borderBottom = 'none';
                }
                if(collabBranchInput) {
                    collabBranchInput.readOnly = true;
                    collabBranchInput.disabled = true;
                    collabBranchInput.style.borderBottom = 'none';
                }
                if(collabRoleInput) {
                    collabRoleInput.readOnly = true;
                    collabRoleInput.disabled = true;
                    collabRoleInput.style.borderBottom = 'none';
                }
            } else {
                // Habilitar si es admin
                const collabNameInput = document.getElementById('collab-name');
                const collabBranchInput = document.getElementById('collab-branch');
                const collabRoleInput = document.getElementById('collab-role');
                
                if(collabNameInput) {
                    collabNameInput.readOnly = false;
                    collabNameInput.disabled = false;
                    collabNameInput.style.borderBottom = '';
                }
                if(collabBranchInput) {
                    collabBranchInput.readOnly = false;
                    collabBranchInput.disabled = false;
                    collabBranchInput.style.borderBottom = '';
                }
                if(collabRoleInput) {
                    collabRoleInput.readOnly = false;
                    collabRoleInput.disabled = false;
                    collabRoleInput.style.borderBottom = '';
                }
            }

            // Llenar select de periodos
            const pSel = document.getElementById('period-select');
            pSel.innerHTML = '';
            let periods = Object.keys(c.periods);
            if(periods.length === 0) {
                // No hay períodos, usar el por defecto
                c.periods['Semana Actual'] = { scores: {}, commitment: '' };
                periods = ['Semana Actual'];
            }
            periods.forEach(p => { pSel.innerHTML += `<option value="${p}">${p}</option>`; });
            
            // Si el periodo activo no existe en este colaborador, cambiamos al más reciente
            if(!periods.includes(activePeriod)) {
                activePeriod = periods[periods.length-1];
            }
            pSel.value = activePeriod;
            
            loadPeriod(activePeriod);
        }

        function getPerfectScores() {
            let sc = {};
            indicatorBlueprint.forEach(cat => cat.items.forEach(item => sc[item.id] = 10));
            return sc;
        }

        function changePeriod(p) {
            activePeriod = p;
            loadPeriod(p);
        }

        function loadPeriod(p) {
            const periodData = db.collabs[activeCollabId].periods[p];
            const scores = periodData.scores;
            buildIndicatorsAccordion(scores);
            recalculateRatings();
            
            // Cargar el compromiso del período
            const commitmentTextarea = document.getElementById('coaching-commitment');
            if (commitmentTextarea) {
                commitmentTextarea.value = periodData.commitment || '';
                // Hacer readonly si no es admin (auditor, gerente y otros roles no pueden editar)
                if (activeUser.role !== 'admin') {
                    commitmentTextarea.readOnly = true;
                    commitmentTextarea.classList.add('cursor-not-allowed', 'opacity-60');
                    commitmentTextarea.disabled = true;
                } else {
                    commitmentTextarea.readOnly = false;
                    commitmentTextarea.disabled = false;
                    commitmentTextarea.classList.remove('cursor-not-allowed', 'opacity-60');
                }
            }
            
            // Regenerar el plan de coaching automáticamente
            regenerateCoachingPlan();
        }

        // --- GESTIÓN DE PERIODOS ---
        async function createNewPeriod() {
            const name = prompt("Nombre del nuevo periodo (ej. Semana 3, Mes de Junio):");
            if(!name) return;
            if(db.collabs[activeCollabId].periods[name]) {
                showStatusToast("Ese periodo ya existe", "error"); return;
            }
            
            // Llamar al API para cambiar/crear el período
            try {
                const response = await fetch(`/collaborators/${activeCollabId}/change-period`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        period_name: name
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Actualizar localmente
                    db.collabs[activeCollabId].periods[name] = data.period;
                    activePeriod = name;
                    loadCollaborator(activeCollabId);
                    showStatusToast("Periodo creado y seleccionado");
                } else {
                    showStatusToast('Error al crear período: ' + (data.message || 'Error desconocido'), 'error');
                }
            } catch (error) {
                console.error('Error creating period:', error);
                showStatusToast('Error de conexión al crear período', 'error');
            }
        }

        async function renamePeriod() {
            const newName = prompt("Ingresa el nuevo nombre para este periodo:", activePeriod);
            if(!newName || newName === activePeriod) return;
            if(db.collabs[activeCollabId].periods[newName]) {
                showStatusToast("Ya existe un periodo con ese nombre. Usa otro.", "error");
                return;
            }
            
            // Renombrar en el servidor
            try {
                const response = await fetch(`/collaborators/${activeCollabId}/rename-period`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        old_name: activePeriod,
                        new_name: newName
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Actualizar localmente
                    db.collabs[activeCollabId].periods[newName] = db.collabs[activeCollabId].periods[activePeriod];
                    delete db.collabs[activeCollabId].periods[activePeriod];
                    activePeriod = newName;
                    loadCollaborator(activeCollabId);
                    showStatusToast("Periodo renombrado con éxito");
                } else {
                    showStatusToast('Error: ' + (data.message || 'Error desconocido'), 'error');
                }
            } catch (error) {
                console.error('Error renaming period:', error);
                showStatusToast('Error de conexión al renombrar período', 'error');
            }
        }

        async function deletePeriod() {
            if(Object.keys(db.collabs[activeCollabId].periods).length <= 1) {
                showStatusToast("Seguridad: No puedes eliminar el único periodo de este colaborador.", "error");
                return;
            }
            
            if(!confirm(`¿Estás totalmente seguro que deseas eliminar el periodo "${activePeriod}" y sus calificaciones?`)) {
                return;
            }
            
            // Eliminar en el servidor
            try {
                const response = await fetch(`/collaborators/${activeCollabId}/delete-period`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        period_name: activePeriod
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Actualizar localmente
                    delete db.collabs[activeCollabId].periods[activePeriod];
                    activePeriod = data.first_period.period_name;
                    db.collabs[activeCollabId].periods[activePeriod] = data.first_period;
                    loadCollaborator(activeCollabId);
                    showStatusToast("Periodo eliminado correctamente");
                } else {
                    showStatusToast('Error: ' + (data.message || 'Error desconocido'), 'error');
                }
            } catch (error) {
                console.error('Error deleting period:', error);
                showStatusToast('Error de conexión al eliminar período', 'error');
            }
        }

        // --- GRÁFICA DE EVOLUCIÓN HISTÓRICA ---
        let evolutionChartInstance = null;
        function showEvolutionChart() {
            document.getElementById('evolution-modal').classList.remove('hidden');
            const ctx = document.getElementById('evolutionChartCanvas').getContext('2d');
            const collab = db.collabs[activeCollabId];
            const labels = Object.keys(collab.periods);
            
            // Calcula las calificaciones de cada periodo dinámicamente
            const data = labels.map(p => {
                let wP = 0, wU = 0;
                indicatorBlueprint.forEach(cat => {
                    let cS = 0, cM = 0;
                    cat.items.forEach(i => { cS += collab.periods[p].scores[i.id] !== undefined ? collab.periods[p].scores[i.id] : 10; cM += 10; });
                    wP += ((cS/cM)*100) * (cat.weight/100); wU += cat.weight;
                });
                return (wP / (wU/100)).toFixed(2);
            });

            if(evolutionChartInstance) evolutionChartInstance.destroy();
            evolutionChartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: labels,
                    datasets: [{ label: 'Calificación Final %', data: data, borderColor: '#818cf8', backgroundColor: 'rgba(129, 140, 248, 0.2)', fill: true, tension: 0.3, pointBackgroundColor: '#c7d2fe', pointRadius: 5, borderWidth: 3 }]
                },
                options: { responsive: true, maintainAspectRatio: false, scales: { y: { suggestedMin: 50, suggestedMax: 100 } }, plugins: { legend: { display: false } } }
            });
        }

        // --- EXTRACCIÓN Y LECTURA DE DASHBOARDS HTML ANTERIORES ---
        function processImportFile(event) {
            const file = event.target.files[0];
            if(!file) return;
            showStatusToast("Extrayendo datos de la versión anterior...", "success");
            const reader = new FileReader();
            reader.onload = function(e) {
                const text = e.target.result;
                importFromOldHTML(text);
                event.target.value = '';
            };
            reader.readAsText(file);
        }

        async function importFromOldHTML(text) {
            let imported = 0;
            try {
                // Motor de escaneo con Regex para detectar la base de datos inyectada en variables "defaultDB" o "database"
                const v3Regex = /const\s+defaultDB\s*=\s*(\{[\s\S]*?"collabs"\s*:\s*\{[\s\S]*?\});/i;
                const matchV3 = text.match(v3Regex);
                
                if(matchV3 && matchV3[1]) {
                    const oldV3 = new Function("return " + matchV3[1])();
                    if(oldV3.collabs) {
                        showStatusToast("Importando colaboradores...", "success");
                        
                        for (const c of Object.values(oldV3.collabs)) {
                            try {
                                // Verificar si el colaborador ya existe
                                if(db.collabs[c.id]) {
                                    // Ya existe, solo agregar períodos nuevos
                                    for (const [periodName, periodData] of Object.entries(c.periods)) {
                                        if (!db.collabs[c.id].periods[periodName]) {
                                            // Crear período con sus puntajes
                                            const response = await fetch(`/collaborators/${c.id}/change-period`, {
                                                method: 'POST',
                                                headers: {
                                                    'Content-Type': 'application/json',
                                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                                },
                                                body: JSON.stringify({ period_name: periodName })
                                            });
                                            
                                            if (response.ok) {
                                                const data = await response.json();
                                                if (data.success) {
                                                    // Guardar puntajes del período
                                                    for (const [indicatorId, score] of Object.entries(periodData.scores || {})) {
                                                        await fetch(`/collaborators/${c.id}/scores`, {
                                                            method: 'POST',
                                                            headers: {
                                                                'Content-Type': 'application/json',
                                                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                                            },
                                                            body: JSON.stringify({
                                                                period_name: periodName,
                                                                indicator_id: indicatorId,
                                                                score: score
                                                            })
                                                        });
                                                    }
                                                    imported++;
                                                }
                                            }
                                        }
                                    }
                                } else {
                                    // Colaborador nuevo - crear
                                    const response = await fetch('/collaborators', {
                                        method: 'POST',
                                        headers: {
                                            'Content-Type': 'application/json',
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                        },
                                        body: JSON.stringify({
                                            name: c.name,
                                            branch: c.branch || '',
                                            role: c.role || '',
                                            area: c.area || 'General'
                                        })
                                    });
                                    
                                    if (response.ok) {
                                        const data = await response.json();
                                        if (data.success) {
                                            const newCollabId = data.collaborator.id;
                                            
                                            // Crear períodos y puntajes
                                            for (const [periodName, periodData] of Object.entries(c.periods || {})) {
                                                // Crear período
                                                await fetch(`/collaborators/${newCollabId}/change-period`, {
                                                    method: 'POST',
                                                    headers: {
                                                        'Content-Type': 'application/json',
                                                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                                    },
                                                    body: JSON.stringify({ period_name: periodName })
                                                });
                                                
                                                // Guardar puntajes
                                                for (const [indicatorId, score] of Object.entries(periodData.scores || {})) {
                                                    await fetch(`/collaborators/${newCollabId}/scores`, {
                                                        method: 'POST',
                                                        headers: {
                                                            'Content-Type': 'application/json',
                                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                                        },
                                                        body: JSON.stringify({
                                                            period_name: periodName,
                                                            indicator_id: indicatorId,
                                                            score: score
                                                        })
                                                    });
                                                }
                                            }
                                            imported++;
                                        }
                                    }
                                }
                            } catch (error) {
                                console.error('Error importing collaborator:', error);
                            }
                        }
                    }
                }
            } catch(e) { console.error("Error extrayendo datos HTML", e); }

            if(imported > 0) { 
                // Recargar datos desde el servidor
                await loadCollaboratorsFromAPI();
                populateCollabSelect();
                loadCollaborator(activeCollabId);
                showStatusToast(`¡Éxito! Se importaron ${imported} colaboradores con toda su información.`); 
            } else { 
                showStatusToast("No se encontraron datos extraíbles en este archivo. Posiblemente estaba vacío.", "error"); 
            }
        }

        async function updateCollabMeta(field, val) {
            // Actualizar inmediatamente en UI
            db.collabs[activeCollabId][field] = val;
            if(field === 'name') {
                populateCollabSelect();
                if(document.getElementById('collab-avatar')) document.getElementById('collab-avatar').textContent = val.substring(0,2).toUpperCase();
            }
            
            // Guardar en el servidor
            try {
                const updateData = {};
                updateData[field] = val;
                
                const response = await fetch(`/collaborators/${activeCollabId}`, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify(updateData)
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showStatusToast('Colaborador actualizado', 'success');
                } else {
                    showStatusToast('Error al actualizar: ' + (data.message || 'Error desconocido'), 'error');
                    // Revertir cambio
                    await loadCollaboratorsFromAPI();
                    loadCollaborator(activeCollabId);
                }
            } catch (error) {
                console.error('Error updating collaborator:', error);
                showStatusToast('Error de conexión al actualizar', 'error');
            }
        }

        // --- COACHING Y DESARROLLO PROFESIONAL ---
        async function updateCollabCommitment(val) {
            // Solo admins pueden editar
            if(activeUser.role !== 'admin') {
                showStatusToast("Solo Administradores pueden editar", "error");
                return;
            }
            
            // Actualizar en el objeto local
            db.collabs[activeCollabId].periods[activePeriod].commitment = val;
            
            // Guardar en el servidor
            try {
                const response = await fetch(`/collaborators/${activeCollabId}/commitment`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        period_name: activePeriod,
                        commitment: val
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    showStatusToast('Compromiso guardado', 'success');
                } else {
                    showStatusToast('Error al guardar compromiso: ' + (data.message || 'Error desconocido'), 'error');
                }
            } catch (error) {
                console.error('Error saving commitment:', error);
                showStatusToast('Error de conexión al guardar', 'error');
            }
        }

        function regenerateCoachingPlan() {
            if(!activeCollabId || !db.collabs[activeCollabId]) {
                showStatusToast('Selecciona un colaborador primero', 'error');
                return;
            }
            
            const scores = db.collabs[activeCollabId].periods[activePeriod].scores;
            const strengths = [];
            const opportunities = [];
            
            // Analizar cada indicador y clasificar según puntaje
            indicatorBlueprint.forEach(cat => {
                cat.items.forEach(item => {
                    const score = scores[item.id] || 10;
                    
                    if (score === 10) {
                        // Excelencia (10 puntos)
                        strengths.push({
                            name: item.name,
                            category: cat.name,
                            score: score,
                            desc: item.desc || ''
                        });
                    } else if (score <= 4) {
                        // Áreas de oportunidad crítica (1-4 puntos)
                        opportunities.push({
                            name: item.name,
                            category: cat.name,
                            score: score,
                            desc: item.desc || '',
                            priority: 'alta'
                        });
                    } else if (score === 7) {
                        // Áreas de mejora moderada (7 puntos)
                        opportunities.push({
                            name: item.name,
                            category: cat.name,
                            score: score,
                            desc: item.desc || '',
                            priority: 'media'
                        });
                    }
                });
            });
            
            // Renderizar fortalezas
            const strengthsContainer = document.getElementById('coaching-strengths');
            if (strengthsContainer) {
                if (strengths.length > 0) {
                    let html = '<div class="space-y-3">';
                    strengths.forEach(s => {
                        html += `
                            <div class="flex items-start gap-3 bg-emerald-500/10 border border-emerald-500/30 rounded-xl p-3">
                                <i class="fa-solid fa-star text-emerald-400 text-sm mt-0.5"></i>
                                <div class="flex-1">
                                    <div class="text-xs font-bold text-emerald-300">${s.name}</div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">${s.category}</div>
                                    ${s.desc ? `<div class="text-[10px] text-slate-500 mt-1">${s.desc}</div>` : ''}
                                </div>
                                <span class="text-xs font-black text-emerald-400">${s.score}/10</span>
                            </div>
                        `;
                    });
                    html += '</div>';
                    strengthsContainer.innerHTML = html;
                } else {
                    strengthsContainer.innerHTML = '<p class="text-slate-500 text-xs text-center pt-8">Aún no hay indicadores con puntuación de excelencia (10/10).</p>';
                }
            }
            
            // Renderizar oportunidades
            const opportunitiesContainer = document.getElementById('coaching-opportunities');
            if (opportunitiesContainer) {
                if (opportunities.length > 0) {
                    let html = '<div class="space-y-3">';
                    opportunities.forEach(o => {
                        const priorityColor = o.priority === 'alta' ? 'red' : 'amber';
                        const priorityLabel = o.priority === 'alta' ? 'Prioridad Alta' : 'Mejora Continua';
                        
                        html += `
                            <div class="flex items-start gap-3 bg-${priorityColor}-500/10 border border-${priorityColor}-500/30 rounded-xl p-3">
                                <i class="fa-solid fa-lightbulb text-${priorityColor}-400 text-sm mt-0.5"></i>
                                <div class="flex-1">
                                    <div class="flex items-center gap-2">
                                        <div class="text-xs font-bold text-${priorityColor}-300">${o.name}</div>
                                        <span class="text-[9px] px-2 py-0.5 rounded-full bg-${priorityColor}-500/20 text-${priorityColor}-400 font-bold">${priorityLabel}</span>
                                    </div>
                                    <div class="text-[10px] text-slate-400 mt-0.5">${o.category}</div>
                                    ${o.desc ? `<div class="text-[10px] text-slate-500 mt-1">${o.desc}</div>` : ''}
                                </div>
                                <span class="text-xs font-black text-${priorityColor}-400">${o.score}/10</span>
                            </div>
                        `;
                    });
                    html += '</div>';
                    opportunitiesContainer.innerHTML = html;
                } else {
                    opportunitiesContainer.innerHTML = '<p class="text-slate-500 text-xs text-center pt-8">¡Excelente! Todos los indicadores están en nivel óptimo.</p>';
                }
            }
            
            showStatusToast('Diagnóstico actualizado', 'success');
        }

        // --- LECTURA DE PDF Y EXCEL EXACTA ---
        async function processFileUpload(event) {
            const file = event.target.files[0];
            if(!file) return;

            showStatusToast("Analizando archivo...", "success");

            if(file.name.toLowerCase().endsWith('.pdf')) {
                await extractFromPDF(file);
            } else {
                await extractFromExcel(file);
            }
            event.target.value = ''; // RESET PARA PODER SUBIR EL MISMO ARCHIVO
        }

        async function extractFromPDF(file) {
            try {
                // Validar que hay colaborador activo
                if (!activeCollabId || !db.collabs[activeCollabId]) {
                    showStatusToast("Por favor selecciona un colaborador primero", "error");
                    return;
                }

                // Validar que el período existe
                if (!db.collabs[activeCollabId].periods[activePeriod]) {
                    showStatusToast("Error: Período no encontrado. Recarga la página.", "error");
                    return;
                }

                console.log('Iniciando lectura de PDF:', file.name);
                showStatusToast("Extrayendo texto del PDF...", "success");
                
                pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.16.105/pdf.worker.min.js';
                const data = new Uint8Array(await file.arrayBuffer());
                const pdf = await pdfjsLib.getDocument(data).promise;
                
                console.log(`PDF cargado: ${pdf.numPages} páginas`);
                
                let text = "";
                for(let i=1; i<=pdf.numPages; i++) {
                    const page = await pdf.getPage(i);
                    const content = await page.getTextContent();
                    text += content.items.map(t=>t.str).join(" ");
                }
                
                console.log(`Texto extraído: ${text.length} caracteres`);
                
                if (text.length < 50) {
                    showStatusToast("El PDF parece estar vacío o es una imagen escaneada sin texto extraíble", "error");
                    return;
                }
                
                text = text.replace(/\s+/g, ' ').toLowerCase();
                let found = 0;
                let scores = db.collabs[activeCollabId].periods[activePeriod].scores;

                // Recolectar puntajes encontrados
                const foundScores = [];
                indicatorBlueprint.forEach(cat => {
                    cat.items.forEach(item => {
                        const regex = new RegExp(item.name.toLowerCase() + "[^0-9]{0,60}?\\b(10|9|8|7|4|1)\\b", "i");
                        const m = text.match(regex);
                        if(m && m[1]) {
                            const score = parseInt(m[1]);
                            scores[item.id] = score;
                            foundScores.push({ indicator_id: item.id, score: score });
                            found++;
                            console.log(`Encontrado: ${item.name} = ${score}`);
                        }
                    });
                });

                if(found > 0) {
                    // Actualizar UI inmediatamente
                    loadPeriod(activePeriod);
                    showStatusToast(`PDF Leído. Guardando ${found} métricas...`, "success");
                    
                    // Guardar cada puntaje en el servidor
                    let saved = 0;
                    for (const item of foundScores) {
                        try {
                            const response = await fetch(`/collaborators/${activeCollabId}/scores`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                },
                                body: JSON.stringify({
                                    period_name: activePeriod,
                                    indicator_id: item.indicator_id,
                                    score: item.score
                                })
                            });
                            const data = await response.json();
                            if (data.success) saved++;
                        } catch (error) {
                            console.error('Error saving score:', error);
                        }
                    }
                    showStatusToast(`✅ PDF Leído. ${saved}/${found} métricas guardadas.`, "success");
                } else {
                    showStatusToast("❌ No se encontraron coincidencias en el PDF. Verifica que los nombres de indicadores coincidan o usa la plantilla Excel.", "error");
                    console.log('Texto del PDF:', text.substring(0, 500) + '...');
                }
            } catch(e) { 
                console.error('Error al leer PDF:', e); 
                showStatusToast(`Error al leer PDF: ${e.message}`, "error"); 
            }
        }

        async function extractFromExcel(file) {
            try {
                // Validar que hay colaborador activo
                if (!activeCollabId || !db.collabs[activeCollabId]) {
                    showStatusToast("Por favor selecciona un colaborador primero", "error");
                    return;
                }

                // Validar que el período existe
                if (!db.collabs[activeCollabId].periods[activePeriod]) {
                    showStatusToast("Error: Período no encontrado. Recarga la página.", "error");
                    return;
                }

                console.log('Iniciando lectura de Excel:', file.name);
                showStatusToast("Procesando archivo Excel...", "success");

                const data = await file.arrayBuffer();
                const workbook = XLSX.read(data, { type: 'array' });
                const firstSheet = workbook.Sheets[workbook.SheetNames[0]];
                const rows = XLSX.utils.sheet_to_json(firstSheet);
                
                console.log(`Excel cargado: ${rows.length} filas`);
                
                if (rows.length === 0) {
                    showStatusToast("El archivo Excel está vacío", "error");
                    return;
                }
                
                let found = 0;
                let scores = db.collabs[activeCollabId].periods[activePeriod].scores;

                // Recolectar puntajes encontrados
                const foundScores = [];
                rows.forEach(row => {
                    let name = String(row['Indicador'] || row['indicador'] || row['Name'] || '').toLowerCase().trim();
                    let val = parseInt(row['Calificacion'] || row['calificacion'] || row['Score']);
                    
                    if(name && !isNaN(val)) {
                        indicatorBlueprint.forEach(cat => cat.items.forEach(item => {
                            if(item.name.toLowerCase() === name || item.id === name) {
                                scores[item.id] = val;
                                foundScores.push({ indicator_id: item.id, score: val });
                                found++;
                                console.log(`Encontrado: ${item.name} = ${val}`);
                            }
                        }));
                    }
                });

                if(found > 0) {
                    // Actualizar UI inmediatamente
                    loadPeriod(activePeriod);
                    showStatusToast(`Excel Leído. Guardando ${found} métricas...`, "success");
                    
                    // Guardar cada puntaje en el servidor
                    let saved = 0;
                    for (const item of foundScores) {
                        try {
                            const response = await fetch(`/collaborators/${activeCollabId}/scores`, {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                                },
                                body: JSON.stringify({
                                    period_name: activePeriod,
                                    indicator_id: item.indicator_id,
                                    score: item.score
                                })
                            });
                            const data = await response.json();
                            if (data.success) saved++;
                        } catch (error) {
                            console.error('Error saving score:', error);
                        }
                    }
                    showStatusToast(`✅ Excel Leído. ${saved}/${found} métricas guardadas.`, "success");
                } else {
                    showStatusToast("❌ Formato de Excel no reconocido. Verifica que tenga columnas 'Indicador' y 'Calificacion'", "error");
                    console.log('Primera fila del Excel:', rows[0]);
                }
            } catch(e) { 
                console.error('Error al leer Excel:', e); 
                showStatusToast(`Error al leer Excel: ${e.message}`, "error"); 
            }
        }

        function downloadExcelTemplate() {
            const data = [];
            indicatorBlueprint.forEach(cat => {
                cat.items.forEach(item => {
                    data.push({ "Indicador": item.name, "Calificacion": 10 });
                });
            });
            const ws = XLSX.utils.json_to_sheet(data);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Evaluacion");
            XLSX.writeFile(wb, "Plantilla_Exacta_Evaluacion.xlsx");
        }

        // --- SISTEMA DE COLORES SEMÁFORO 90-80-70 ---
        function getStatusColor(percent) {
            if (percent >= 90) return { text: "text-emerald-400", bg: "bg-emerald-500", raw: "emerald" };
            if (percent >= 80) return { text: "text-yellow-400", bg: "bg-yellow-500", raw: "yellow" };
            return { text: "text-red-400", bg: "bg-red-500", raw: "red" };
        }

        function buildIndicatorsAccordion(scores) {
            const container = document.getElementById('indicators-accordion-container');
            container.innerHTML = '';

            indicatorBlueprint.forEach(cat => {
                let html = `
                    <div class="bg-slate-900/40 border border-slate-800 rounded-2xl overflow-hidden">
                        <div class="p-3 bg-slate-900/80 border-b border-slate-800 flex justify-between cursor-pointer" onclick="toggleAccordion('${cat.id}')">
                            <div class="font-bold text-xs text-white uppercase">${cat.name}</div>
                            <div class="text-xs font-bold" id="badge-cat-${cat.id}">0%</div>
                        </div>
                        <div class="p-4 space-y-4 hidden" id="body-${cat.id}">
                `;

                cat.items.forEach(item => {
                    let sc = scores[item.id] !== undefined ? scores[item.id] : 10;
                    html += `
                        <div class="border-b border-slate-800/50 pb-3">
                            <div class="flex justify-between items-center mb-2">
                                <div class="text-xs font-bold text-slate-200">${item.name}</div>
                                <div class="text-[10px] text-brand-400 font-bold" id="lbl-${item.id}">${sc}/10</div>
                            </div>
                            <div class="grid grid-cols-4 gap-2">
                    `;
                    
                    item.rubrics.forEach(rub => {
                        const isC = sc === rub.score;
                        let colorC = "bg-slate-950/40 border-slate-800 text-slate-500";
                        if(isC) {
                            if(rub.score===10) colorC = "bg-emerald-500/10 border-emerald-500 text-emerald-400";
                            else if(rub.score>=7) colorC = "bg-yellow-500/10 border-yellow-500 text-yellow-400";
                            else if(rub.score===4) colorC = "bg-orange-500/10 border-orange-500 text-orange-400";
                            else colorC = "bg-red-500/10 border-red-500 text-red-400";
                        }
                        // Deshabilitar botones si no es admin (auditor y gerente en modo lectura)
                        const isDisabled = activeUser.role !== 'admin';
                        const disabledClass = isDisabled ? 'opacity-50 cursor-not-allowed' : 'cursor-pointer hover:opacity-80';
                        const onClickAttr = isDisabled ? '' : `onclick="setScore('${item.id}', ${rub.score})"`;
                        html += `
                            <button ${onClickAttr} class="p-2 border rounded-xl text-[9px] text-left leading-tight transition-all ${colorC} ${disabledClass}" ${isDisabled ? 'disabled' : ''}>
                                ${rub.label}
                            </button>
                        `;
                    });
                    html += `</div></div>`;
                });
                html += `</div></div>`;
                container.innerHTML += html;
            });
            // Reabrir la categoría que estaba activa antes de recargar
            if (activeAccordionCategory && document.getElementById('body-' + activeAccordionCategory)) {
                document.getElementById('body-' + activeAccordionCategory).classList.remove('hidden');
            } else {
                // Si no hay ninguna guardada, abrir Soft Skills por defecto
                document.getElementById('body-soft_skills').classList.remove('hidden');
                activeAccordionCategory = 'soft_skills';
            }
        }

        function toggleAccordion(categoryId) {
            const body = document.getElementById('body-' + categoryId);
            
            // Si la categoría está cerrada, cerrar todas las demás primero
            if (body.classList.contains('hidden')) {
                // Cerrar todas
                indicatorBlueprint.forEach(cat => {
                    document.getElementById('body-' + cat.id).classList.add('hidden');
                });
                // Abrir la seleccionada
                body.classList.remove('hidden');
                activeAccordionCategory = categoryId;
            } else {
                // Si ya está abierta, cerrarla
                body.classList.add('hidden');
            }
        }

        async function setScore(id, score) {
            // Validar permisos: solo admin puede editar
            if(activeUser.role !== 'admin') {
                showStatusToast('Solo administradores pueden editar calificaciones', 'error');
                return;
            }
            
            // Actualizar inmediatamente en la UI
            db.collabs[activeCollabId].periods[activePeriod].scores[id] = score;
            loadPeriod(activePeriod);
            
            // Guardar en el servidor
            try {
                const response = await fetch(`/collaborators/${activeCollabId}/scores`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        period_name: activePeriod,
                        indicator_id: id,
                        score: score
                    })
                });
                
                const data = await response.json();
                
                if (!data.success) {
                    showStatusToast('Error al guardar puntaje: ' + (data.message || 'Error desconocido'), 'error');
                    // Revertir en caso de error
                    await loadCollaboratorsFromAPI();
                    loadPeriod(activePeriod);
                }
            } catch (error) {
                console.error('Error saving score:', error);
                showStatusToast('Error de conexión al guardar puntaje', 'error');
            }
        }

        function recalculateRatings() {
            const scores = db.collabs[activeCollabId].periods[activePeriod].scores;
            let rawS = 0, rawM = 0, weightP = 0, weightU = 0;
            const stats = [];

            indicatorBlueprint.forEach(cat => {
                let cS = 0, cM = 0;
                cat.items.forEach(i => { cS += scores[i.id]||10; cM += 10; });
                rawS += cS; rawM += cM;
                const cP = (cS/cM)*100;
                weightP += (cP * (cat.weight/100));
                weightU += cat.weight;
                stats.push({ name: cat.name, percent: cP });
                
                const b = document.getElementById(`badge-cat-${cat.id}`);
                if(b) {
                    const c = getStatusColor(cP);
                    b.textContent = `${cP.toFixed(1)}%`;
                    b.className = `text-xs font-bold ${c.text}`;
                }
            });

            const finalP = weightP / (weightU/100);
            
            // Actualizar Final UI
            const cFinal = getStatusColor(finalP);
            document.getElementById('final-score-percent').textContent = `${finalP.toFixed(2)}%`;
            document.getElementById('collab-final-badge').textContent = `${finalP.toFixed(2)}%`;
            document.getElementById('collab-final-badge').className = `text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-900 ${cFinal.text}`;
            document.getElementById('final-score-fraction').textContent = `${rawS} / ${rawM}`;
            document.getElementById('final-score-circle').setAttribute('stroke-dashoffset', 175.9 - (175.9*(finalP/100)));
            document.getElementById('final-score-circle').className = `transition-all duration-1000 ${cFinal.text}`;

            renderCategorySummaryBars(stats);
            updateRadarChart(stats);
        }

        function renderCategorySummaryBars(stats) {
            const cont = document.getElementById('category-summary-list');
            cont.innerHTML = '';
            stats.forEach(s => {
                const c = getStatusColor(s.percent);
                cont.innerHTML += `
                    <div>
                        <div class="flex justify-between items-center text-[10px] font-bold uppercase mb-1">
                            <span class="text-slate-300">${s.name}</span><span class="${c.text}">${s.percent.toFixed(1)}%</span>
                        </div>
                        <div class="w-full bg-slate-950 h-2 rounded-full overflow-hidden border border-slate-900">
                            <div class="${c.bg} h-full" style="width: ${s.percent}%"></div>
                        </div>
                    </div>
                `;
            });
        }

        function updateRadarChart(stats) {
            const ctx = document.getElementById('categoryRadarChart').getContext('2d');
            if(radarChartInstance) radarChartInstance.destroy();
            radarChartInstance = new Chart(ctx, {
                type: 'radar',
                data: {
                    labels: stats.map(s=>s.name),
                    datasets: [{
                        data: stats.map(s=>s.percent),
                        backgroundColor: 'rgba(234, 88, 12, 0.2)', borderColor: '#ea580c', borderWidth: 2, pointBackgroundColor: '#fbbf24'
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display:false } }, scales: { r: { suggestedMin: 50, suggestedMax: 100, ticks: { display: false } } } }
            });
        }

        // --- GESTIÓN DE USUARIOS ---
        async function openUserManager() {
            if(activeUser.role !== 'admin') { showStatusToast("Solo Administradores", "error"); return; }
            document.getElementById('users-modal').classList.remove('hidden');
            await renderUsersTable();
            populateLinkSelect();
        }
        function closeUserManager() { document.getElementById('users-modal').classList.add('hidden'); }

        function toggleUserPasswordVisibility() {
            const passwordInput = document.getElementById('u-password');
            const eyeIcon = document.getElementById('user-eye-icon');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }

        async function renderUsersTable() {
            const tb = document.getElementById('users-table-body');
            tb.innerHTML = '<tr><td colspan="4" class="p-4 text-center text-slate-500">Cargando...</td></tr>';
            
            try {
                const response = await fetch('/users', {
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await response.json();
                
                tb.innerHTML = '';
                if(data.success && data.users.length > 0) {
                    data.users.forEach(usr => {
                        const link = usr.linked_collab_id && db.collabs[usr.linked_collab_id] 
                            ? db.collabs[usr.linked_collab_id].name 
                            : 'Ninguno (Admin)';
                        const roleName = usr.role === 'admin' ? 'Admin' : 'Colaborador';
                        tb.innerHTML += `
                            <tr class="hover:bg-slate-800/30">
                                <td class="p-2 text-white font-bold">${usr.nickname} <span class="text-slate-500 text-[10px]">${usr.name}</span></td>
                                <td class="p-2 text-slate-400">${roleName}</td>
                                <td class="p-2 text-slate-400">${link}</td>
                                <td class="p-2 text-right">
                                    <button onclick="editUser(${usr.id})" class="text-amber-400 p-1"><i class="fa-solid fa-pen"></i></button>
                                    <button onclick="deleteUser(${usr.id})" class="text-red-400 p-1 ml-2"><i class="fa-solid fa-trash"></i></button>
                                </td>
                            </tr>
                        `;                    });
                } else {
                    tb.innerHTML = '<tr><td colspan="4" class="p-4 text-center text-slate-500">No hay usuarios</td></tr>';
                }
            } catch (error) {
                console.error('Error cargando usuarios:', error);
                tb.innerHTML = '<tr><td colspan="4" class="p-4 text-center text-red-500">Error cargando usuarios</td></tr>';
            }
        }

        function populateLinkSelect() {
            const sel = document.getElementById('u-linked');
            sel.innerHTML = '<option value="">Ninguno</option>';
            Object.values(db.collabs).forEach(c => { sel.innerHTML += `<option value="${c.id}">${c.name}</option>`; });
        }

        async function saveUser() {
            const userId = document.getElementById('edit-user-id').value;
            const name = document.getElementById('u-name').value.trim();
            const nickname = document.getElementById('u-nickname').value.trim();
            const email = document.getElementById('u-email').value.trim();
            const p = document.getElementById('u-password').value.trim();
            const r = document.getElementById('u-role').value;
            const l = document.getElementById('u-linked').value;

            if(!name) { showStatusToast("Nombre requerido", "error"); return; }
            if(!nickname) { showStatusToast("Nickname requerido", "error"); return; }
            if(!userId && !p) { showStatusToast("Contraseña requerida para nuevos usuarios", "error"); return; }

            const userData = {
                name: name,
                nickname: nickname,
                email: email || null,
                role: r,
                linked_collab_id: l || null
            };
            
            if(p) userData.password = p;

            try {
                const url = userId ? `/users/${userId}` : '/users';
                const method = userId ? 'PUT' : 'POST';
                
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify(userData)
                });
                
                if (!response.ok) {
                    const text = await response.text();
                    let errorMsg = "Error al guardar usuario";
                    try {
                        const errorData = JSON.parse(text);
                        errorMsg = errorData.message || errorMsg;
                        if (errorData.errors) {
                            // Obtener todos los mensajes de error
                            const errors = [];
                            for (const [field, messages] of Object.entries(errorData.errors)) {
                                if (Array.isArray(messages)) {
                                    // Traducir mensajes comunes
                                    messages.forEach(msg => {
                                        if (msg.includes('unique') || msg === 'validation.unique') {
                                            if (field === 'email') errors.push('El email ya está registrado');
                                            else if (field === 'nickname') errors.push('El nickname ya existe');
                                            else if (field === 'name') errors.push('El nombre de usuario ya existe');
                                            else errors.push(`El ${field} ya está en uso`);
                                        } else if (msg.includes('required')) {
                                            errors.push(`El campo ${field} es requerido`);
                                        } else if (msg.includes('email')) {
                                            errors.push('El email no es válido');
                                        } else if (msg.includes('min')) {
                                            errors.push(`El campo ${field} es muy corto`);
                                        } else {
                                            errors.push(msg);
                                        }
                                    });
                                }
                            }
                            if (errors.length > 0) errorMsg = errors[0];
                        }
                    } catch (e) {
                        console.error('Error parsing error response:', text);
                    }
                    showStatusToast(errorMsg, "error");
                    return;
                }
                
                const data = await response.json();
                
                if(data.success) {
                    showStatusToast(userId ? "Usuario actualizado" : "Usuario creado");
                    await renderUsersTable();
                    cancelUserEdit();
                } else {
                    showStatusToast(data.message || "Error al guardar usuario", "error");
                }
            } catch (error) {
                console.error('Error guardando usuario:', error);
                showStatusToast("Error de conexión al guardar usuario", "error");
            }
        }

        async function editUser(userId) {
            try {
                const response = await fetch('/users', {
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await response.json();
                
                if(data.success) {
                    const usr = data.users.find(u => u.id === userId);
                    if(usr) {
                        document.getElementById('user-form-title').textContent = "Editar Usuario";
                        document.getElementById('user-form-box').classList.replace('border-slate-800', 'border-amber-500/50');
                        document.getElementById('edit-user-id').value = usr.id;
                        document.getElementById('u-name').value = usr.name;
                        document.getElementById('u-nickname').value = usr.nickname || '';
                        document.getElementById('u-email').value = usr.email || '';
                        document.getElementById('u-password').value = '';
                        document.getElementById('u-password').placeholder = 'Dejar vacío para no cambiar';
                        document.getElementById('u-role').value = usr.role;
                        document.getElementById('u-linked').value = usr.linked_collab_id || '';
                        document.getElementById('btn-cancel-user').classList.remove('hidden');
                    }
                }
            } catch (error) {
                console.error('Error cargando usuario:', error);
                showStatusToast("Error al cargar usuario", "error");
            }
        }

        function cancelUserEdit() {
            document.getElementById('user-form-title').textContent = "Crear Nuevo Usuario";
            document.getElementById('user-form-box').classList.replace('border-amber-500/50', 'border-slate-800');
            document.getElementById('edit-user-id').value = '';
            document.getElementById('u-name').value = '';
            document.getElementById('u-nickname').value = '';
            document.getElementById('u-email').value = '';
            document.getElementById('u-password').value = '';
            document.getElementById('u-password').placeholder = '••••';
            document.getElementById('u-role').value = 'auditor';
            document.getElementById('u-linked').value = '';
            document.getElementById('btn-cancel-user').classList.add('hidden');
        }

        async function deleteUser(userId) {
            if(!confirm('¿Estás seguro de eliminar este usuario?')) return;
            
            try {
                const response = await fetch(`/users/${userId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                
                const data = await response.json();
                
                if(data.success) {
                    showStatusToast("Usuario eliminado");
                    await renderUsersTable();
                } else {
                    showStatusToast(data.message || "Error al eliminar usuario", "error");
                }
            } catch (error) {
                console.error('Error eliminando usuario:', error);
                showStatusToast("Error al eliminar usuario", "error");
            }
        }

        // --- MONITOR DE SESIONES ---
        async function openSessionMonitor() {
            if(activeUser.role !== 'admin') { showStatusToast("Solo Administradores", "error"); return; }
            document.getElementById('sessions-modal').classList.remove('hidden');
            await loadActiveSessions();
        }
        
        function closeSessionMonitor() { 
            document.getElementById('sessions-modal').classList.add('hidden'); 
        }
        
        function switchSessionTab(tabName) {
            // Ocultar todas las tabs
            document.getElementById('session-tab-active').classList.add('hidden');
            document.getElementById('session-tab-history').classList.add('hidden');
            document.getElementById('session-tab-stats').classList.add('hidden');
            
            // Remover estilos activos de todos los botones
            ['tab-active', 'tab-history', 'tab-stats'].forEach(id => {
                const btn = document.getElementById(id);
                btn.classList.remove('text-cyan-400', 'border-b-2', 'border-cyan-500', 'bg-slate-900/50');
                btn.classList.add('text-slate-400');
            });
            
            // Activar tab seleccionada
            const activeTab = document.getElementById(`tab-${tabName}`);
            activeTab.classList.add('text-cyan-400', 'border-b-2', 'border-cyan-500', 'bg-slate-900/50');
            activeTab.classList.remove('text-slate-400');
            
            document.getElementById(`session-tab-${tabName}`).classList.remove('hidden');
            
            // Cargar datos según la tab
            if (tabName === 'active') loadActiveSessions();
            if (tabName === 'history') loadSessionHistory();
            if (tabName === 'stats') loadSessionStats();
        }
        
        async function loadActiveSessions() {
            const container = document.getElementById('active-sessions-container');
            container.innerHTML = '<div class="text-center text-slate-500 py-8">Cargando...</div>';
            
            try {
                const response = await fetch('/sessions/active', {
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await response.json();
                
                if (data.success) {
                    if (data.active_sessions.length === 0) {
                        container.innerHTML = '<div class="text-center text-slate-500 py-8">No hay usuarios conectados</div>';
                        return;
                    }
                    
                    container.innerHTML = '';
                    data.active_sessions.forEach(session => {
                        const roleColor = session.user_role === 'admin' ? 'text-purple-400' : 'text-cyan-400';
                        const roleName = session.user_role === 'admin' ? 'Administrador' : 'Colaborador';
                        
                        container.innerHTML += `
                            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-4 flex items-center justify-between">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-gradient-to-tr from-cyan-500 to-blue-500 rounded-xl flex items-center justify-center text-white text-lg font-black">
                                        ${session.user_name.substring(0, 2).toUpperCase()}
                                    </div>
                                    <div>
                                        <div class="text-sm font-bold text-white">${session.user_name}</div>
                                        <div class="text-[10px] ${roleColor} font-semibold">${roleName}</div>
                                        <div class="text-[10px] text-slate-500">${session.user_email}</div>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div class="text-xs text-slate-400">Conectado desde:</div>
                                    <div class="text-sm font-bold text-white">${session.time_elapsed}</div>
                                    <div class="text-[10px] text-slate-500">${session.login_time}</div>
                                    <div class="text-[10px] text-cyan-400 mt-1">⏱ ${session.duration_formatted}</div>
                                </div>
                            </div>
                        `;
                    });
                } else {
                    container.innerHTML = '<div class="text-center text-red-400 py-8">Error: ' + data.message + '</div>';
                }
            } catch (error) {
                console.error('Error cargando sesiones activas:', error);
                container.innerHTML = '<div class="text-center text-red-400 py-8">Error al cargar sesiones activas</div>';
            }
        }
        
        async function loadSessionHistory() {
            const tbody = document.getElementById('history-table-body');
            tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-slate-500">Cargando...</td></tr>';
            
            try {
                const response = await fetch('/sessions/history', {
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await response.json();
                
                if (data.success) {
                    if (data.sessions.length === 0) {
                        tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-slate-500">No hay historial de sesiones</td></tr>';
                        return;
                    }
                    
                    tbody.innerHTML = '';
                    data.sessions.forEach(session => {
                        const roleColor = session.user_role === 'admin' ? 'text-purple-400' : 'text-cyan-400';
                        const roleName = session.user_role === 'admin' ? 'Admin' : 'Colaborador';
                        const statusBadge = session.is_active 
                            ? '<span class="text-[10px] px-2 py-0.5 bg-green-500/20 text-green-400 rounded-full">Activo</span>'
                            : '<span class="text-[10px] px-2 py-0.5 bg-slate-700 text-slate-400 rounded-full">Finalizado</span>';
                        
                        tbody.innerHTML += `
                            <tr class="hover:bg-slate-800/30">
                                <td class="p-2">
                                    <div class="font-bold text-white">${session.user_name}</div>
                                    <div class="text-[10px] text-slate-500">${session.user_email}</div>
                                </td>
                                <td class="p-2 ${roleColor} text-xs font-semibold">${roleName}</td>
                                <td class="p-2 text-xs text-slate-300">
                                    <div>${session.login_date}</div>
                                    <div class="text-[10px] text-slate-500">${session.login_time}</div>
                                </td>
                                <td class="p-2 text-xs text-slate-300">
                                    <div>${session.logout_date || '-'}</div>
                                    <div class="text-[10px] text-slate-500">${session.logout_time || '-'}</div>
                                </td>
                                <td class="p-2 text-xs text-cyan-400 font-semibold">${session.duration_formatted}</td>
                                <td class="p-2">${statusBadge}</td>
                            </tr>
                        `;
                    });
                } else {
                    tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-red-400">Error: ' + data.message + '</td></tr>';
                }
            } catch (error) {
                console.error('Error cargando historial:', error);
                tbody.innerHTML = '<tr><td colspan="6" class="p-4 text-center text-red-400">Error al cargar historial</td></tr>';
            }
        }
        
        async function loadSessionStats() {
            const container = document.getElementById('stats-container');
            container.innerHTML = '<div class="col-span-3 text-center text-slate-500 py-8">Cargando...</div>';
            
            try {
                const response = await fetch('/sessions/stats', {
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });
                const data = await response.json();
                
                if (data.success) {
                    const stats = data.stats;
                    const avgDuration = stats.average_session_duration ? Math.floor(stats.average_session_duration / 60) : 0;
                    
                    container.innerHTML = `
                        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 text-center">
                            <div class="text-4xl font-black text-cyan-400 mb-2">${stats.currently_online}</div>
                            <div class="text-xs text-slate-400 uppercase font-bold">Usuarios en Línea</div>
                        </div>
                        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 text-center">
                            <div class="text-4xl font-black text-green-400 mb-2">${stats.today_logins}</div>
                            <div class="text-xs text-slate-400 uppercase font-bold">Ingresos Hoy</div>
                        </div>
                        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 text-center">
                            <div class="text-4xl font-black text-purple-400 mb-2">${stats.today_unique_users}</div>
                            <div class="text-xs text-slate-400 uppercase font-bold">Usuarios Únicos Hoy</div>
                        </div>
                        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 text-center">
                            <div class="text-4xl font-black text-amber-400 mb-2">${avgDuration}m</div>
                            <div class="text-xs text-slate-400 uppercase font-bold">Duración Promedio</div>
                        </div>
                        <div class="bg-slate-950 border border-slate-800 rounded-2xl p-6 text-center">
                            <div class="text-4xl font-black text-blue-400 mb-2">${stats.total_sessions_last_7_days}</div>
                            <div class="text-xs text-slate-400 uppercase font-bold">Sesiones (7 días)</div>
                        </div>
                    `;
                } else {
                    container.innerHTML = '<div class="col-span-3 text-center text-red-400 py-8">Error: ' + data.message + '</div>';
                }
            } catch (error) {
                console.error('Error cargando estadísticas:', error);
                container.innerHTML = '<div class="col-span-3 text-center text-red-400 py-8">Error al cargar estadísticas</div>';
            }
        }

        // --- COLABORADORES ---
        function openNewCollaboratorModal() {
            // Limpiar campos
            document.getElementById('modal-collab-name').value = '';
            document.getElementById('modal-collab-branch').value = '';
            document.getElementById('modal-collab-role').value = '';
            
            document.getElementById('new-collab-modal').classList.remove('hidden');
        }
        
        async function createNewCollaborator(defName="", defBranch="", defRole="") {
            const n = defName || document.getElementById('modal-collab-name').value.trim();
            if(!n) {
                showStatusToast('El nombre es obligatorio', 'error');
                return;
            }
            
            // Crear en el servidor
            try {
                const response = await fetch('/collaborators', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        name: n,
                        branch: defBranch || document.getElementById('modal-collab-branch')?.value || '',
                        role: defRole || document.getElementById('modal-collab-role')?.value || '',
                        area: 'General'
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Agregar localmente
                    db.collabs[data.collaborator.id] = data.collaborator;
                    
                    document.getElementById('new-collab-modal').classList.add('hidden');
                    
                    // Limpiar campos del modal
                    document.getElementById('modal-collab-name').value = '';
                    document.getElementById('modal-collab-branch').value = '';
                    document.getElementById('modal-collab-role').value = '';
                    
                    if(!defName) {
                        populateCollabSelect();
                        changeCollaborator(data.collaborator.id);
                        showStatusToast("Creado exitosamente");
                    }
                } else {
                    showStatusToast('Error al crear colaborador: ' + (data.message || 'Error desconocido'), 'error');
                }
            } catch (error) {
                console.error('Error creating collaborator:', error);
                showStatusToast('Error de conexión al crear colaborador', 'error');
            }
        }

        async function deleteCurrentCollaborator() {
            if(Object.keys(db.collabs).length <= 1) {
                showStatusToast("No puedes borrar al último", "error");
                return;
            }
            
            if(!confirm("¿Seguro de borrar al colaborador actual y TODO su historial?")) {
                return;
            }
            
            // Eliminar en el servidor
            try {
                const response = await fetch(`/collaborators/${activeCollabId}`, {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    // Eliminar localmente
                    delete db.collabs[activeCollabId];
                    activeCollabId = Object.keys(db.collabs)[0];
                    populateCollabSelect();
                    loadCollaborator(activeCollabId);
                    showStatusToast("Colaborador eliminado correctamente");
                } else {
                    showStatusToast('Error al eliminar colaborador: ' + (data.message || 'Error desconocido'), 'error');
                }
            } catch (error) {
                console.error('Error deleting collaborator:', error);
                showStatusToast('Error de conexión al eliminar colaborador', 'error');
            }
        }

        async function refreshRubrics(silent = false) {
            if (!silent) {
                showStatusToast("Actualizando datos desde el servidor...", "success");
            }
            
            // Guardar el colaborador y período actuales
            const currentCollabId = activeCollabId;
            const currentPeriod = activePeriod;
            
            // Recargar todos los datos desde el servidor
            const loaded = await loadCollaboratorsFromAPI();
            
            if (loaded) {
                // Restaurar el colaborador activo (si aún existe)
                if (db.collabs[currentCollabId]) {
                    activeCollabId = currentCollabId;
                    
                    // Verificar si el período actual existe en el colaborador
                    if (db.collabs[currentCollabId].periods[currentPeriod]) {
                        activePeriod = currentPeriod;
                    } else {
                        // Si el período no existe, usar el primero disponible
                        const periods = Object.keys(db.collabs[currentCollabId].periods);
                        activePeriod = periods[0] || 'Semana Actual';
                    }
                    
                    // Recargar la UI con los datos actualizados
                    loadCollaborator(activeCollabId);
                    
                    // Actualizar indicador de última actualización
                    const now = new Date();
                    const timeStr = now.toLocaleTimeString('es-ES', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                    const updateIndicator = document.getElementById('last-update-time');
                    if (updateIndicator) {
                        updateIndicator.textContent = `Actualizado: ${timeStr}`;
                    }
                    
                    if (!silent) {
                        showStatusToast("✓ Datos actualizados correctamente", "success");
                    }
                } else {
                    // El colaborador ya no existe
                    if (!silent) {
                        showStatusToast("El colaborador fue eliminado", "error");
                    }
                    // Cargar el primer colaborador disponible
                    const keys = Object.keys(db.collabs);
                    if (keys.length > 0) {
                        activeCollabId = keys[0];
                        populateCollabSelect();
                        loadCollaborator(activeCollabId);
                    }
                }
            } else {
                if (!silent) {
                    showStatusToast("Error al actualizar datos", "error");
                }
            }
        }

        function showStatusToast(message, type = "success") {
            const oldToast = document.getElementById('app-toast');
            if (oldToast) oldToast.remove();

            const toast = document.createElement('div');
            toast.id = 'app-toast';
            
            const bgColor = type === 'success' ? 'bg-emerald-900/90 border-emerald-500' : 'bg-red-900/90 border-red-500';
            const icon = type === 'success' ? 'fa-solid fa-circle-check text-emerald-400' : 'fa-solid fa-circle-exclamation text-red-400';

            toast.className = `fixed bottom-5 right-5 z-[100] flex items-center gap-3 border ${bgColor} text-white px-5 py-3.5 rounded-2xl shadow-xl backdrop-blur transition-all duration-300 translate-y-10 opacity-0 no-print`;
            toast.innerHTML = `
                <i class="${icon} text-lg"></i>
                <div class="text-xs font-bold">${message}</div>
            `;
            document.body.appendChild(toast);

            setTimeout(() => {
                toast.classList.remove('translate-y-10', 'opacity-0');
            }, 50);

            setTimeout(() => {
                toast.classList.add('translate-y-10', 'opacity-0');
                setTimeout(() => toast.remove(), 300);
            }, 4500);
        }

        // Variable para controlar el auto-refresh
        let autoRefreshInterval = null;

        // Inicializar dashboard al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            initDashboard();
            showStatusToast('Bienvenido {{ $user->name }}', 'success');
            
            // Auto-refresh para auditores (cada 15 segundos)
            if (activeUser.role === 'auditor') {
                autoRefreshInterval = setInterval(async () => {
                    console.log('[Auto-refresh] Actualizando datos para auditor...');
                    await refreshRubrics(true); // true = modo silencioso
                }, 15000); // 15 segundos
                
                console.log('[Auto-refresh] Habilitado para cuenta de auditor (cada 15s)');
            }
        });

    </script>
</body>
</html>