# Migración HTML → Vue 3 Components + Pinia

## Estado Actual ✅

La migración ha completado exitosamente:
- Proyecto compila sin errores
- Estructura de componentes Vue creada
- Stores Pinia configurados
- Todos los módulos importados correctamente

## Estructura de Directorio

```
resources/js/
├── stores/
│   ├── auth.js          # Autenticación y NIP
│   ├── dashboard.js     # Datos de colaboradores, períodos, indicadores
│   └── users.js         # Gestión de usuarios
│
├── pages/
│   └── Dashboard.vue    # Página principal del sistema
│
├── components/
│   ├── LoginModal.vue              # Pantalla de login
│   ├── DashboardHeader.vue         # Header principal con controles
│   ├── CollaboratorCard.vue        # Tarjeta del colaborador
│   ├── IndicatorAccordion.vue      # Acordeón de indicadores (rúbricas)
│   ├── RadarChart.vue              # Gráfico radar de fortaleza
│   ├── CategorySummary.vue         # Resumen de categorías
│   ├── UserManager.vue             # Gestión de usuarios
│   ├── NewCollaboratorModal.vue    # Modal para crear colaborador
│   ├── NipModal.vue                # Modal de verificación NIP
│   └── EvolutionChartModal.vue     # Modal de evolución histórica
│
├── router/
│   └── index.js         # Rutas (actualizado)
│
├── App.vue              # Componente raíz (actualizado)
└── app.js               # Entry point (actualizado con Pinia)
```

## Características Implementadas

### Autenticación (auth.js)
- Login/Logout
- Gestión de usuarios
- Verificación de NIP
- Almacenamiento en localStorage

### Dashboard (dashboard.js)
- Gestión de colaboradores
- Gestión de períodos
- Cálculo de scores y porcentajes
- Importación de datos desde HTML
- Blueprint de indicadores (6 categorías, 28 items)
- Cálculos de estadísticas

### Componentes UI
- **LoginModal**: Pantalla de autenticación
- **DashboardHeader**: Header con selectores y botones
- **CollaboratorCard**: Información del colaborador y puntaje final
- **IndicatorAccordion**: Rúbricas de evaluación (bloqueadas/desbloqueadas con NIP)
- **RadarChart**: Gráfico de fortaleza global
- **CategorySummary**: Barras de cumplimiento por categoría
- **UserManager**: CRUD de usuarios y configuración NIP
- **Modales**: New Collaborator, NIP Verification, Evolution Chart

## Flujo de Datos

```
LoginModal (usuario/contraseña) 
  ↓
authStore.login()
  ↓
Dashboard (carga colaboradores y períodos)
  ↓
DashboardHeader (selector de colaborador/período)
  ↓
CollaboratorCard + IndicatorAccordion
  ↓
dashboardStore.setScore() → recalculation
  ↓
RadarChart + CategorySummary (visualización actualizada)
```

## Estado Persistido

### localStorage (TeppanSystemDB_v3)
```json
{
  "settings": { "globalNip": "1234" },
  "users": {
    "username": { "pass": "...", "role": "admin|auditor", "linkedId": "..." }
  },
  "collabs": {
    "id": {
      "name": "...",
      "branch": "...",
      "role": "...",
      "periods": {
        "Semana Actual": { "scores": {...}, "commitment": "..." }
      }
    }
  }
}
```

## Próximos Pasos (Fase 5)

### 1. Integración con Laravel API
- Crear endpoints para CRUD de colaboradores
- Crear endpoints para CRUD de usuarios
- Crear endpoints para archivos (PDF/Excel)
- Actualizar stores para usar axios

### 2. Características Pendientes
- [ ] Upload de PDF (lectura de texto)
- [ ] Upload de Excel (lectura con XLSX)
- [ ] Descarga de template Excel
- [ ] Exportación de reportes
- [ ] Sincronización con API Laravel

### 3. Endpoints Laravel Requeridos

```
GET    /api/collaborators              # Listar colaboradores
POST   /api/collaborators              # Crear colaborador
GET    /api/collaborators/{id}         # Ver colaborador
PUT    /api/collaborators/{id}         # Actualizar colaborador
DELETE /api/collaborators/{id}         # Eliminar colaborador

GET    /api/users                      # Listar usuarios
POST   /api/users                      # Crear usuario
PUT    /api/users/{id}                 # Actualizar usuario
DELETE /api/users/{id}                 # Eliminar usuario

POST   /api/upload/pdf                 # Subir PDF
POST   /api/upload/excel               # Subir Excel
GET    /api/template/excel             # Descargar template
```

## Usuarios de Prueba

Predefinidos en localStorage:
- **admin** / **123** (Rol: admin)
- **roberto_admin** / **admin2026** (Rol: admin)

## NIP de Prueba
- **1234** (por defecto)

## Desarrollo Local

```bash
# Compilar
npm run build

# Desarrollo (si está configurado)
npm run dev

# El build se genera en public/build/
```

## Notas Importantes

1. **localStorage vs API**: Actualmente usa localStorage. Para producción, migrar a API Laravel.
2. **Indicadores**: El blueprint está hardcodeado. Considerar hacerlo configurable desde API.
3. **Gráficos**: Chart.js instalado y funcionando. Responsive en todos los tamaños.
4. **Estilos**: Tailwind 4.1.18 + tema personalizado con colores brand.
5. **Autenticación**: Guard en router para requerir autenticación en Dashboard.

## Troubleshooting

**Login no funciona**: Verificar que localStorage está habilitado en el navegador.

**Gráficos vacíos**: Verificar que existen colaboradores y períodos creados.

**Componentes no cargan**: Verificar imports en los componentes.
