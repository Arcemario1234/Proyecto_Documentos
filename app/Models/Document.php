<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    protected $fillable = ['name', 'description', 'category_id', 'price', 'file_path', 'version', 'file_type', 'file_size', 'original_filename'];

    protected $casts = [
        'price' => 'decimal:2',
    ];

    // Tipos de archivo soportados
    const SUPPORTED_TYPES = [
        'application/pdf' => 'pdf',
        'application/msword' => 'doc',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
        'application/vnd.ms-excel' => 'xls',
        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'xlsx',
        'application/vnd.ms-powerpoint' => 'ppt',
        'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'pptx',
        'text/plain' => 'txt',
        'text/csv' => 'csv',
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(DocumentCategory::class);
    }

    public function purchases(): HasMany
    {
        return $this->hasMany(Purchase::class);
    }

    /**
     * Obtener la extensión del archivo
     */
    public function getFileExtension(): string
    {
        if ($this->original_filename) {
            return strtolower(pathinfo($this->original_filename, PATHINFO_EXTENSION));
        }
        
        return self::SUPPORTED_TYPES[$this->file_type] ?? 'desconocido';
    }

    /**
     * Verificar si el archivo es un PDF
     */
    public function isPdf(): bool
    {
        return $this->file_type === 'application/pdf';
    }

    /**
     * Verificar si es un documento Word
     */
    public function isWord(): bool
    {
        return in_array($this->file_type, [
            'application/msword',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document'
        ]);
    }

    /**
     * Verificar si es una hoja de cálculo
     */
    public function isSpreadsheet(): bool
    {
        return in_array($this->file_type, [
            'application/vnd.ms-excel',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'text/csv'
        ]);
    }

    /**
     * Verificar si es una presentación
     */
    public function isPresentation(): bool
    {
        return in_array($this->file_type, [
            'application/vnd.ms-powerpoint',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation'
        ]);
    }

    /**
     * Verificar si es una imagen
     */
    public function isImage(): bool
    {
        return in_array($this->file_type, [
            'image/jpeg',
            'image/png'
        ]);
    }

    /**
     * Obtener el icono del archivo
     */
    public function getFileIcon(): string
    {
        if ($this->isPdf()) return 'document-pdf';
        if ($this->isWord()) return 'document-word';
        if ($this->isSpreadsheet()) return 'document-spreadsheet';
        if ($this->isPresentation()) return 'presentation';
        if ($this->isImage()) return 'image';
        return 'document';
    }

    /**
     * Obtener el label del tipo de archivo
     */
    public function getFileTypeLabel(): string
    {
        $types = [
            'application/pdf' => 'PDF',
            'application/msword' => 'Word 97-2003',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'Word (.docx)',
            'application/vnd.ms-excel' => 'Excel 97-2003',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' => 'Excel (.xlsx)',
            'application/vnd.ms-powerpoint' => 'PowerPoint 97-2003',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation' => 'PowerPoint (.pptx)',
            'text/plain' => 'Texto (.txt)',
            'text/csv' => 'CSV',
            'image/jpeg' => 'Imagen JPEG',
            'image/png' => 'Imagen PNG',
        ];

        return $types[$this->file_type] ?? 'Documento';
    }

    /**
     * Formatear tamaño de archivo legible
     */
    public function getFormattedFileSize(): string
    {
        if (!$this->file_size) return 'Desconocido';

        $units = ['B', 'KB', 'MB', 'GB'];
        $bytes = $this->file_size;
        $i = 0;

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }
}

