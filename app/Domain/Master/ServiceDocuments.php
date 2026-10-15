<?php

namespace App\Domain\Master;

use App\Domain\Content\RichTextSanitizer;
use App\Models\Service;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

final class ServiceDocuments
{
    public function __construct(private readonly RichTextSanitizer $sanitizer) {}

    /**
     * @param  array<string, mixed>  $rules
     * @return array<string, mixed>
     */
    public function rules(array $rules = []): array
    {
        return [
            ...$rules,
            'complaint_officer' => ['nullable', 'string', 'max:20000'],
            'sop' => ['nullable', 'file', 'max:5120', $this->extensionRule(['pdf'])],
            'complaint_decree' => ['nullable', 'file', 'max:5120', $this->extensionRule(['pdf'])],
            'recognition' => ['nullable', 'file', 'max:5120', $this->extensionRule(['pdf', 'jpg', 'jpeg', 'png', 'webp'])],
        ];
    }

    public function officer(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $clean = $this->sanitizer->clean($value);
        $plain = trim(html_entity_decode(strip_tags(str_replace('&nbsp;', ' ', $clean))));

        return $plain === '' ? null : $clean;
    }

    public function plain(mixed $value): string
    {
        if (! is_string($value)) {
            return '';
        }

        return trim(html_entity_decode(strip_tags(str_replace('&nbsp;', ' ', $value))));
    }

    public function store(Service $service, Request $request): void
    {
        $this->storeDocument($service, $request->file('sop'), 'sop', 'sop_path', 'sop_name', ['pdf']);
        $this->storeDocument($service, $request->file('complaint_decree'), 'complaint_decree', 'complaint_decree_path', 'complaint_decree_name', ['pdf']);
        $this->storeDocument($service, $request->file('recognition'), 'recognition', 'recognition_path', 'recognition_name', ['pdf', 'jpg', 'jpeg', 'png', 'webp']);
    }

    /**
     * @param  list<string>  $extensions
     */
    private function extensionRule(array $extensions): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($extensions): void {
            if (! $value instanceof UploadedFile) {
                return;
            }

            $extension = strtolower($value->getClientOriginalExtension());

            if (! in_array($extension, $extensions, true) || str_contains($value->getClientOriginalName(), '..')) {
                $fail('Berkas harus '.implode(', ', $extensions).'.');
            }
        };
    }

    /**
     * @param  list<string>  $extensions
     */
    private function storeDocument(Service $service, mixed $file, string $field, string $pathColumn, string $nameColumn, array $extensions): void
    {
        if (! $file instanceof UploadedFile) {
            return;
        }

        $extension = strtolower($file->getClientOriginalExtension());

        if (! in_array($extension, $extensions, true) || str_contains($file->getClientOriginalName(), '..')) {
            throw ValidationException::withMessages([
                $field => 'Berkas harus '.implode(', ', $extensions).'.',
            ]);
        }

        $current = $service->{$pathColumn};

        if (is_string($current) && $current !== '') {
            Storage::disk('local')->delete($current);
        }

        $path = $file->store('service-documents/'.$service->id, 'local');
        $service->forceFill([
            $pathColumn => $path,
            $nameColumn => $file->getClientOriginalName(),
        ])->save();
    }
}
