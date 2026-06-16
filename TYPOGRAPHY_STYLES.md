# Estilos Tipográficos - Dashboard Original

Aquí están todos los estilos tipográficos y de diseño del archivo HTML original que puedes copiar a tu proyecto Vue.

## 1. Google Fonts Import

Añade esto en el `<head>` de tu `index.html`:

```html
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
```

O en tu `tailwind.config.js`:

```javascript
theme: {
    extend: {
        fontFamily: {
            sans: ['Inter', 'sans-serif']
        }
    }
}
```

## 2. Configuración de Tailwind CSS

```javascript
tailwind.config = {
    darkMode: 'class',
    theme: {
        extend: {
            fontFamily: { 
                sans: ['Inter', 'sans-serif'] 
            },
            colors: {
                brand: { 
                    50: '#fdf8f6', 
                    500: '#ea580c', 
                    600: '#ea580c', 
                    700: '#c2410c', 
                    950: '#090503' 
                }
            }
        }
    }
}
```

## 3. Estilos CSS Base

```css
/* Scrollbar Personalizado */
::-webkit-scrollbar { 
    width: 6px; 
    height: 6px; 
}

::-webkit-scrollbar-track { 
    background: #090d16; 
}

::-webkit-scrollbar-thumb { 
    background: #1e293b; 
    border-radius: 4px; 
}

::-webkit-scrollbar-thumb:hover { 
    background: #ea580c; 
}

/* Marca de agua */
.watermark {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
    pointer-events: none;
    opacity: 0.04;
    background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='350' height='350' viewBox='0 0 350 350'><text x='50%' y='50%' fill='%23ffffff' font-size='12' font-family='Inter, sans-serif' font-weight='bold' text-anchor='middle' transform='rotate(-30 175 175)' opacity='0.8'>ISAURO ROBERTO SALAS CASTILLO</text></svg>");
    background-repeat: repeat;
}
```

## 4. Clases Tipográficas Usadas en el HTML

| Clase | Ejemplo | Uso |
|-------|---------|-----|
| `font-black` | `h1, h2` | Títulos principales (peso 900) |
| `font-bold` | Botones, labels | Énfasis (peso 700) |
| `font-semibold` | Selectores | Medio énfasis (peso 600) |
| `text-2xl` | Títulos modales | Muy grande |
| `text-xl` | Títulos header | Grande |
| `text-sm` | Inputs | Pequeño |
| `text-xs` | Labels, badges | Muy pequeño |
| `text-[10px]` | Footer | Micro |
| `uppercase` | Títulos, labels | Convertir a mayúsculas |

## 5. Paleta de Colores Tipográficos

```
Blancos/Primarios:
- text-white           // Blanco puro
- text-slate-100       // Muy claro
- text-slate-200       // Claro

Secundarios:
- text-slate-300       // Gris claro
- text-slate-400       // Gris medio
- text-slate-500       // Gris oscuro

Brand/Acentos:
- text-brand-500       // Naranja principal (#ea580c)
- text-amber-500       // Ámbar dorado
- text-amber-400       // Ámbar claro
- text-indigo-400      // Azul índigo
- text-emerald-400     // Verde esmeralda
- text-red-400         // Rojo
- text-purple-400      // Púrpura
```

## 6. Ejemplo de Componente con Estos Estilos

```vue
<template>
  <!-- Título Principal -->
  <h1 class="text-xl font-black text-white uppercase">
    Indicadores de <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-500 to-amber-400">Gestión</span>
  </h1>

  <!-- Etiqueta Pequeña -->
  <span class="bg-brand-500/10 text-brand-500 text-[10px] font-bold px-2 py-0.5 rounded-full uppercase">
    Auditoría - Roberto Salas
  </span>

  <!-- Botón con Tipografía -->
  <button class="bg-brand-500 text-white font-bold text-xs px-3 py-2 rounded-xl flex items-center gap-2">
    <i class="fa-solid fa-plus"></i> Nuevo
  </button>

  <!-- Texto Secundario -->
  <p class="text-xs text-slate-400 font-semibold">
    Indicadores de Gestión de Desempeño
  </p>
</template>
```

## 7. Para Migrar a tu Proyecto Vue

### En `tailwind.config.js`:

```javascript
export default {
  content: [
    "./index.html",
    "./src/**/*.{vue,js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
      },
      colors: {
        brand: {
          50: '#fdf8f6',
          500: '#ea580c',
          600: '#ea580c',
          700: '#c2410c',
          950: '#090503'
        }
      }
    },
  },
  plugins: [],
}
```

### En `index.html`:

```html
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
```

### En tu CSS global (`src/css/main.css` o similar):

```css
::-webkit-scrollbar { 
    width: 6px; 
    height: 6px; 
}

::-webkit-scrollbar-track { 
    background: #090d16; 
}

::-webkit-scrollbar-thumb { 
    background: #1e293b; 
    border-radius: 4px; 
}

::-webkit-scrollbar-thumb:hover { 
    background: #ea580c; 
}

.watermark {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
    pointer-events: none;
    opacity: 0.04;
    background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='350' height='350' viewBox='0 0 350 350'><text x='50%' y='50%' fill='%23ffffff' font-size='12' font-family='Inter, sans-serif' font-weight='bold' text-anchor='middle' transform='rotate(-30 175 175)' opacity='0.8'>ISAURO ROBERTO SALAS CASTILLO</text></svg>");
    background-repeat: repeat;
}
```
