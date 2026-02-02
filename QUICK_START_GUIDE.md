# Guía Rápida de Configuración - Sistema de Documentos

## 1. Verificar Migraciones
```bash
php artisan migrate
```
✅ Se deben agregar las columnas: `file_type`, `file_size`, `original_filename`

## 2. Crear Symlink para Storage
```bash
php artisan storage:link
```
✅ Esto permite acceder a archivos: `/storage/documents/...`

## 3. Crear Carpeta de Documentos
```bash
mkdir -p storage/app/documents/2025/01
chmod 755 storage/app/documents -R
```

## 4. Probar Componente de Carga

Accede a: `http://localhost:8000/admin/cargar-documento`

Formulario de carga:
```
- Nombre: ISO 27001:2022
- Descripción: Norma de seguridad de la información
- Categoría: ISO
- Precio: 49.99
- Versión: 2022
- Archivo: (selecciona un PDF, Word, Excel, etc)
```

Click en "Cargar Documento"

✅ Debería aparecer: "Documento cargado exitosamente"

## 5. Verificar en Base de Datos

```bash
php artisan tinker
```

```php
# Ver documentos
>>> $doc = \App\Models\Document::latest()->first()
>>> echo $doc->name
>>> echo $doc->getFileTypeLabel()
>>> echo $doc->getFormattedFileSize()
```

## 6. Probar Flujo Completo

1. **Ir a catálogo**: `http://localhost:8000/catalogo`
   - ✅ Debería ver el documento nuevo

2. **Comprar documento**:
   - Click "Comprar"
   - Debería ver QR y formulario de comprobante

3. **Enviar pago**: 
   - Sube un archivo PNG/JPG como comprobante
   - Click "Enviar Pago"

4. **Aprobar pago** (como admin en BD):
```bash
php artisan tinker
>>> $purchase = \App\Models\Purchase::latest()->first()
>>> $purchase->update(['status' => 'approved', 'approved_at' => now()])
```

5. **Ver documento**:
   - Ir a `http://localhost:8000/mis-documentos`
   - Click "Ver"
   - Debería mostrar documento según su tipo:
     - PDF: visor incrustado
     - Word/Excel/PPT: información + botón descargar
     - Imágenes: vista previa

## 7. Tipos de Archivo Soportados

| Tipo | Extensiones | Vista Previa |
|------|-------------|-------------|
| PDF | .pdf | ✅ Incrustada |
| Word | .doc, .docx | ❌ Información + Descargar |
| Excel | .xls, .xlsx | ❌ Información + Descargar |
| PowerPoint | .ppt, .pptx | ❌ Información + Descargar |
| Imágenes | .jpg, .png | ✅ Incrustada |
| Texto | .txt, .csv | ❌ Información + Descargar |

## 8. Rutas del Sistema

| Ruta | Propósito |
|------|-----------|
| `/catalogo` | Ver todos los documentos |
| `/admin/cargar-documento` | Cargar nuevo documento |
| `/documento/{id}/comprar` | Comprar documento |
| `/mis-documentos` | Ver mis documentos comprados |
| `/documento/{purchase}/visualizar` | Ver documento |
| `/pagos/historial` | Historial de pagos |

## 9. Estructura de Archivos

Los archivos se guardan organizados por fecha:
```
storage/app/documents/
├── 2025/01/archivo1.pdf (si lo subes el 28 de enero)
├── 2025/02/archivo2.docx (si lo subes en febrero)
└── ...
```

## 10. Debugging

### Si el archivo no se ve:
```bash
# Verificar que el archivo existe
ls storage/app/documents/2025/01/

# Verificar que storage:link está creado
ls -l public/storage

# Verificar que la BD tiene la información correcta
php artisan tinker
>>> \App\Models\Document::find(1)->toArray()
```

### Si falla el upload:
```bash
# Verificar permisos
chmod 755 storage/app -R

# Verificar que el archivo es menor a 100MB
ls -lh storage/app/documents/2025/01/
```

### Si no se muestra el visor:
```bash
# Verificar que el tipo MIME es correcto
php artisan tinker
>>> $doc = \App\Models\Document::find(1)
>>> echo $doc->file_type
>>> echo $doc->isPdf() # true o false
```

## 11. Comandos Útiles

```bash
# Limpiar storage
php artisan optimize:clear

# Regenerar symlink
php artisan storage:link --force

# Ver migraciones ejecutadas
php artisan migrate:status

# Revertar última migración
php artisan migrate:rollback

# Resetear todo (⚠️ Cuidado!)
php artisan migrate:fresh --seed
```

## 12. Notas Importantes

- Los archivos se guardan en `storage/app/documents/YYYY/MM/`
- El acceso vía web es `/storage/documents/YYYY/MM/archivo.pdf`
- El almacenamiento real es `storage/app/documents/YYYY/MM/archivo.pdf`
- El tamaño máximo es 100MB
- Solo usuarios autenticados pueden acceder
- Solo usuarios con pago aprobado pueden ver documentos
- Los archivos se descargan con el nombre original
- Se valida automáticamente el tipo MIME

