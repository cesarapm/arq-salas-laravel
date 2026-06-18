<!DOCTYPE html>
<html lang="es" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar Sesión - Indicadores de Gestión</title>
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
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

    <!-- PANTALLA DE LOGIN -->
    <div class="fixed inset-0 z-50 bg-slate-950 flex flex-col items-center justify-center p-4">
        <div class="absolute inset-0 overflow-hidden pointer-events-none opacity-20">
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[800px] bg-brand-500 rounded-full blur-[150px]"></div>
        </div>
        <div class="bg-slate-900 border border-slate-800 rounded-3xl p-8 w-full max-w-sm shadow-2xl relative z-10 text-center">
            <div class="w-16 h-16 bg-gradient-to-tr from-brand-500 to-amber-500 rounded-2xl flex items-center justify-center mx-auto mb-6 shadow-lg">
                <i class="fa-solid fa-user-shield text-white text-3xl"></i>
            </div>
            <h2 class="text-2xl font-black text-white mb-2">Acceso al Sistema</h2>
            <p class="text-xs text-slate-400 mb-8">Indicadores de Gestión de Desempeño</p>
            
            <form id="login-form" onsubmit="handleLogin(event)" class="space-y-4">
                <input type="text" id="login-user" name="username" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-brand-500 text-white placeholder-slate-500" placeholder="Nickname o nombre de usuario">
                
                <div class="relative">
                    <input type="password" id="login-pass" name="password" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-4 py-3 pr-12 text-sm focus:outline-none focus:border-brand-500 text-white placeholder-slate-500" placeholder="Contraseña">
                    <button type="button" onclick="togglePasswordVisibility()" class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 hover:text-brand-500 transition-colors">
                        <i id="eye-icon" class="fa-solid fa-eye text-lg"></i>
                    </button>
                </div>
                
                <div id="error-message" class="hidden text-red-400 text-xs"></div>
                <button type="submit" class="w-full bg-brand-500 hover:bg-brand-600 text-white font-bold py-3 rounded-xl transition shadow-lg mt-2">Iniciar Sesión</button>
            </form>
        </div>
        <div class="mt-8 text-[10px] text-slate-500 relative z-10">Realizado por Webgeoapm</div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('login-pass');
            const eyeIcon = document.getElementById('eye-icon');
            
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

        async function handleLogin(event) {
            event.preventDefault();
            
            const username = document.getElementById('login-user').value;
            const password = document.getElementById('login-pass').value;
            const errorDiv = document.getElementById('error-message');
            const submitBtn = event.target.querySelector('button[type="submit"]');
            
            // Deshabilitar botón mientras se procesa
            submitBtn.disabled = true;
            submitBtn.textContent = 'Iniciando sesión...';
            errorDiv.classList.add('hidden');
            
            try {
                const response = await fetch('/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ username, password })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    window.location.href = '/dashboard';
                } else {
                    errorDiv.textContent = data.message || 'Usuario o contraseña incorrectos';
                    errorDiv.classList.remove('hidden');
                    submitBtn.disabled = false;
                    submitBtn.textContent = 'Iniciar Sesión';
                }
            } catch (error) {
                errorDiv.textContent = 'Error al iniciar sesión. Inténtalo de nuevo.';
                errorDiv.classList.remove('hidden');
                submitBtn.disabled = false;
                submitBtn.textContent = 'Iniciar Sesión';
            }
        }
    </script>

</body>
</html>
