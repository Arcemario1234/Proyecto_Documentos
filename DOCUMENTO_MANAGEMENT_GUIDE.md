# Sistema de Gestión de Documentos - Guía de Uso

## Descripción General
Este sistema ha sido restructurado para soportar **múltiples tipos de archivos** (PDF, Word, Excel, PowerPoint, Imágenes, etc.) con visualización adaptada para cada formato.

## Características Principales

### 1. **Tipos de Archivo Soportados**
- ✅ **PDF** - Visualización incrustada con toolbar
- ✅ **Word** (.doc, .docx) - Información y descarga
- ✅ **Excel** (.xls, .xlsx) - Información y descarga
- ✅ **PowerPoint** (.ppt, .pptx) - Información y descarga
- ✅ **Imágenes** (.jpg, .png) - Visualización incrustada
- ✅ **Texto** (.txt, .csv) - Información y descarga
- ✅ Máximo tamaño: **100 MB por archivo**

### 2. **Flujo de Documentos**

#### Cargar Documento (Admin)
```
1. Accede a: /admin/cargar-documento
2. Completa el formulario:
   - Nombre del documento
   - Descripción
   - Categoría
   - Precio
   - Versión (opcional)
3. Sube el archivo
4. El sistema detecta automáticamente:
   - Tipo MIME del archivo
   - Tamaño del archivo
   - Nombre original
5. Se guarda en: storage/app/documents/YYYY/MM/filename
```

#### Comprar Documento (Usuario)
```
1. Usuario ve catálogo (/catalogo)
2. Selecciona documento para comprar
3. Genera código QR de pago
4. Sube comprobante de pago
5. Pago pendiente de aprobación
```

#### Visualizar Documento (Usuario)
```
1. Accede a /mis-documentos
2. Si el pago está aprobado, ve botón "Ver"
3. Abre documento en /documento/{purchase}/visualizar
4. Puede descargar el archivo original
5. Para PDF: visualización incrustada
6. Para otros: información y descarga
```

### 3. **Nuevos Campos en Base de Datos**

Tabla `documents`:
```sql
- file_type (string): Tipo MIME del archivo
- file_size (bigInteger): Tamaño en bytes
- original_filename (string): Nombre original del archivo
```

Ejemplo:
```
file_type: "application/pdf"
file_size: 2048000
original_filename: "ISO-27001-2022.pdf"
```

### 4. **Métodos Útiles en el Modelo Document**

```php
// Verificaciones de tipo
$document->isPdf();           // true/false
$document->isWord();          // true/false
$document->isSpreadsheet();   // true/false
$document->isPresentation();  // true/false
$document->isImage();         // true/false

// Información
$document->getFileExtension();     // "pdf"
$document->getFileTypeLabel();     // "PDF"
$document->getFormattedFileSize(); // "2.5 MB"
$document->getFileIcon();          // "document-pdf"
```

### 5. **Estructura de Almacenamiento**

Los archivos se guardan en carpetas por fecha:
```
storage/app/documents/
├── 2025/
│   ├── 01/
│   │   ├── ISO-27001-2022.pdf
│   │   ├── Manual-API.docx
│   │   └── Especificaciones.xlsx
│   └── 02/
│       └── ...
```

### 6. **Componentes Livewire**

#### CargarDocumento
- **Ruta**: `/admin/cargar-documento`
- **Funciones**:
  - Validación de archivo
  - Upload con almacenamiento en carpetas de fecha
  - Extracción automática de metadatos
  - Mensajes de éxito/error

#### VisualizarDocumento
- **Ruta**: `/documento/{purchase}/visualizar`
- **Funciones**:
  - Validación de acceso (usuario propietario)
  - Validación de pago (aprobado)
  - Visor adaptado por tipo de archivo
  - Descarga de archivo original

#### Catalogo
- Muestra todos los documentos
- Filtro por categoría
- Búsqueda en tiempo real
- Muestra estado de compra del usuario

#### CompraDocumento
- Formulario de compra
- Generación de QR de pago
- Upload de comprobante
- Seguimiento de estado

#### MisDocumentos
- Lista documentos comprados
- Botón Ver solo si está aprobado
- Estados: Aprobado, Pendiente, Rechazado

### 7. **Validaciones**

#### En CargarDocumento
```php
- Nombre: requerido, máx 255 caracteres
- Descripción: requerida, máx 1000 caracteres
- Categoría: debe existir en BD
- Precio: número positivo
- Versión: opcional
- Archivo: tipos MIME específicos, máx 100MB
```

#### En VisualizarDocumento
```php
- Usuario debe ser propietario de la compra
- Pago debe estar aprobado
- Archivo debe existir en storage
```

### 8. **Configuración de Storage**

Asegúrate de que el symlink esté creado:
```bash
php artisan storage:link
```

Esto permite acceder a los archivos via URL:
```
/storage/documents/2025/01/archivo.pdf
```

### 9. **Traducciones**

Todos los mensajes están disponibles en Spanish (`lang/es/messages.php`):
- Mensajes de validación
- Etiquetas de formulario
- Mensajes de éxito/error
- Tipo de archivos

### 10. **Flujo Completo del Sistema**

```
┌─────────────────────────────────────────────────────────────┐
│                 ADMINISTRADOR                               │
├─────────────────────────────────────────────────────────────┤
│  /admin/cargar-documento                                    │
│  - Sube documento (PDF, Word, Excel, etc)                  │
│  - Sistema detecta tipo y metadatos automáticamente         │
└────────────────┬────────────────────────────────────────────┘
                 │
                 ▼
        ┌─────────────────────┐
        │  Base de Datos      │
        │  documents table    │
        └────────────────────┬┘
                 │
        ┌────────┴──────────┐
        │                   │
        ▼                   ▼
   ┌──────────────┐  ┌──────────────────┐
   │ /catalogo    │  │ /admin/...       │
   │ USUARIO      │  │ Gestión          │
   └──────┬───────┘  └──────────────────┘
          │
          ▼
   ┌───────────────────┐
   │ /documento/{id}/  │
   │   comprar         │
   │ - QR             │
   │ - Comprobante    │
   └───────┬───────────┘
           │
           ▼
   ┌─────────────────────┐
   │ Pago Pendiente      │
   │ (Aprobación Admin)  │
   └───────┬─────────────┘
           │
   ┌───────┴──────────┐
   │ Aprobado         │
   ▼                  ▼
/mis-documentos   (Rechazado)
   │
   │
   ▼
/documento/{purchase}/visualizar
- Muestra documento según tipo
- PDF: visor incrustado
- Word/Excel/PPT: información + descarga
- Imágenes: vista previa
```

### 11. **Ejemplos de Uso**

#### Cargar un documento
1. Ir a `/admin/cargar-documento`
2. Llenar formulario
3. Seleccionar archivo (cualquier tipo soportado)
4. Click "Cargar Documento"
5. Archivo se guarda y aparece en catálogo

#### Comprar y visualizar
1. Usuario ve documento en `/catalogo`
2. Hace click en "Comprar"
3. Genera QR, sube comprobante
4. Admin aprueba pago
5. Usuario ve "Ver" en `/mis-documentos`
6. Abre visualizador en `/documento/{purchase}/visualizar`
7. Si es PDF: ve documento incrustado
8. Si es Word: ve info y descarga
9. Siempre: puede descargar original

### 12. **Troubleshooting**

**Pregunta: El archivo no se descarga**
- Verifica que `storage:link` está creado
- Verifica que `file_path` es correcto en BD
- Verifica que el archivo existe en `storage/app/documents/`

**Pregunta: El PDF no se muestra incrustado**
- Verifica que el archivo MIME es `application/pdf`
- Verifica que la ruta es correcta
- Prueba con otro PDF

**Pregunta: El upload falla**
- Verifica el tamaño (máx 100MB)
- Verifica el tipo de archivo (debe estar en lista)
- Verifica permisos de carpeta `storage/app`

---

## Resumen de Cambios

✅ Soporte para múltiples tipos de archivos
✅ Visualización adaptada por tipo
✅ Componente de carga para administrador
✅ Metadatos automáticos de archivo
✅ Mejor organización del storage (por fecha)
✅ Validaciones robustas
✅ Mensajes traducidos al español
✅ Manejo de errores mejorado

