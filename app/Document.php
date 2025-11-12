<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_name',
        'product_description',
        'user_guide_path',
        'datasheet_path',
        'brochure_path',
        'external_link',
        'brand', // added brand
    ];

    /**
     * Get the Feather icon class for a file based on its extension.
     *
     * @param string|null $path
     * @return string
     */
    public function getFileIcon(?string $path): string
    {
        if (!$path) {
            return 'icon-file';
        }
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        switch ($extension) {
            case 'pdf':
                return 'icon-file-text pdf-icon';
            case 'doc':
            case 'docx':
                return 'icon-file word-icon';
            case 'jpg':
            case 'jpeg':
            case 'png':
            case 'gif':
                return 'icon-image image-icon';
            default:
                return 'icon-file';
        }
    }
}
