<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use RuntimeException;

/**
 * Upload seguro de ficheiros para a biblioteca de media.
 *
 * - nome aleatório (nunca o nome original), pasta AAAA/MM
 * - imagens raster re-codificadas (remove EXIF e qualquer conteúdo embutido)
 * - variantes "thumb" e "medium" em WebP
 * - SVG sanitizado (sem scripts nem eventos)
 */
class MediaService
{
    public const MAX_KB = 8192;

    public const RASTER_MIMES = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

    public const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif', 'svg'];

    private const MAX_DIMENSION = 2400;

    private const VARIANTS = ['thumb' => 480, 'medium' => 1200];

    public function __construct(private readonly string $disk = 'uploads') {}

    /** Regras de validação Laravel para um campo de upload de imagem. */
    public static function rules(bool $required = false, bool $allowSvg = true): array
    {
        $ext = $allowSvg ? self::ALLOWED_EXTENSIONS : array_diff(self::ALLOWED_EXTENSIONS, ['svg']);
        $mimes = $allowSvg ? array_merge(self::RASTER_MIMES, ['image/svg+xml']) : self::RASTER_MIMES;

        return [
            $required ? 'required' : 'nullable',
            'file',
            'max:'.self::MAX_KB,
            'extensions:'.implode(',', $ext),
            'mimetypes:'.implode(',', $mimes),
        ];
    }

    /**
     * @param  array{folder?: string, title?: string|null, alt?: string|null, is_placeholder?: bool}  $attributes
     */
    public function store(UploadedFile $file, array $attributes = []): Media
    {
        [$path, $meta] = $this->writeFiles($file);

        return Media::create(array_merge($meta, [
            'disk' => $this->disk,
            'path' => $path,
            'original_name' => Str::limit(basename($file->getClientOriginalName()), 250, ''),
            'folder' => $attributes['folder'] ?? 'geral',
            'title' => $attributes['title'] ?? $this->titleFromFilename($file->getClientOriginalName()),
            'alt' => $attributes['alt'] ?? null,
            'is_placeholder' => (bool) ($attributes['is_placeholder'] ?? false),
            'uploaded_by' => Auth::id(),
        ]));
    }

    /**
     * Substitui o ficheiro de um media existente mantendo o id (todas as páginas que o usam
     * passam a mostrar a nova imagem).
     */
    public function replace(Media $media, UploadedFile $file): Media
    {
        $old = $media->allPaths();
        [$path, $meta] = $this->writeFiles($file);

        $media->fill(array_merge($meta, [
            'path' => $path,
            'original_name' => Str::limit(basename($file->getClientOriginalName()), 250, ''),
            'is_placeholder' => false,
        ]))->save();

        Storage::disk($media->disk)->delete($old);

        return $media;
    }

    public function delete(Media $media): void
    {
        if ($media->isInUse()) {
            throw new RuntimeException('Este ficheiro está a ser utilizado e não pode ser eliminado.');
        }

        Storage::disk($media->disk)->delete($media->allPaths());
        $media->delete();
    }

    /**
     * Importa um ficheiro local (usado pelos seeders).
     */
    public function importLocal(string $absolutePath, array $attributes = []): Media
    {
        $file = new UploadedFile($absolutePath, basename($absolutePath), null, null, true);

        return $this->store($file, $attributes);
    }

    /** @return array{0: string, 1: array<string, mixed>} */
    private function writeFiles(UploadedFile $file): array
    {
        $mime = $file->getMimeType();
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->guessExtension() ?: '');

        if (! in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            throw new RuntimeException('Tipo de ficheiro não permitido.');
        }

        $directory = now()->format('Y/m');
        $basename = (string) Str::uuid();
        $storage = Storage::disk($this->disk);

        if ($mime === 'image/svg+xml' || $extension === 'svg') {
            $svg = $this->sanitizeSvg((string) file_get_contents($file->getRealPath()));
            $path = "$directory/$basename.svg";
            $storage->put($path, $svg);

            return [$path, [
                'variants' => null, 'mime_type' => 'image/svg+xml', 'extension' => 'svg',
                'size' => strlen($svg), 'width' => null, 'height' => null,
            ]];
        }

        if (! in_array($mime, self::RASTER_MIMES, true)) {
            throw new RuntimeException('O ficheiro não é uma imagem válida.');
        }

        // O conteúdo tem de ser realmente uma imagem (não basta a extensão/MIME declarados).
        if (@getimagesize($file->getRealPath()) === false) {
            throw new RuntimeException('O ficheiro «'.basename($file->getClientOriginalName()).'» não é uma imagem válida.');
        }

        $manager = new ImageManager(new Driver);
        try {
            $image = $manager->read($file->getRealPath());
        } catch (\Throwable) {
            throw new RuntimeException('Não foi possível processar a imagem «'.basename($file->getClientOriginalName()).'».');
        }
        $image->scaleDown(self::MAX_DIMENSION, self::MAX_DIMENSION);

        // Re-codificação: remove metadados (EXIF/GPS) e qualquer conteúdo embutido.
        $keepAlpha = in_array($mime, ['image/png', 'image/webp', 'image/gif'], true);
        $outExt = $keepAlpha ? ($mime === 'image/gif' ? 'png' : ($mime === 'image/webp' ? 'webp' : 'png')) : 'jpg';
        $encoded = match ($outExt) {
            'jpg' => $image->toJpeg(85),
            'png' => $image->toPng(),
            'webp' => $image->toWebp(85),
        };

        $path = "$directory/$basename.$outExt";
        $storage->put($path, (string) $encoded);

        $variants = [];
        foreach (self::VARIANTS as $name => $width) {
            if ($image->width() > $width) {
                $variant = $manager->read($file->getRealPath())->scaleDown($width, $width * 2);
                $variantPath = "$directory/{$basename}-$name.webp";
                $storage->put($variantPath, (string) $variant->toWebp(80));
                $variants[$name] = $variantPath;
            }
        }

        return [$path, [
            'variants' => $variants ?: null,
            'mime_type' => match ($outExt) {
                'jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'
            },
            'extension' => $outExt,
            'size' => $storage->size($path),
            'width' => $image->width(),
            'height' => $image->height(),
        ]];
    }

    /** Remove scripts, handlers de eventos e referências externas de um SVG. */
    public function sanitizeSvg(string $svg): string
    {
        if (! str_contains($svg, '<svg')) {
            throw new RuntimeException('SVG inválido.');
        }

        $svg = preg_replace('/<\?xml.*?\?>|<!DOCTYPE[^>]*>|<!ENTITY[^>]*>/is', '', $svg);
        $svg = preg_replace('#<(script|foreignObject|iframe|embed|object)\b.*?</\1>#is', '', $svg);
        $svg = preg_replace('#<(script|foreignObject|iframe|embed|object)\b[^>]*/?>#is', '', $svg);
        $svg = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $svg);
        $svg = preg_replace('/(xlink:)?href\s*=\s*("|\')\s*(javascript|data:text|https?:)[^"\']*\2/i', '', $svg);

        return trim($svg);
    }

    private function titleFromFilename(string $name): string
    {
        return Str::of(pathinfo($name, PATHINFO_FILENAME))->replace(['-', '_'], ' ')->squish()->ucfirst()->limit(120, '')->toString();
    }
}
