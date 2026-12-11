<?php

namespace App\Services;

use App\Models\SiteContent;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ContentManager
{
    public function save(
        string $kind,
        string $action,
        ?int $id,
        string $title,
        string $body,
        ?UploadedFile $image,
    ): void {
        $query = SiteContent::query()->select(['id', 'kind', 'title', 'body', 'mime', 'storage_path']);
        $item = $kind === 'poster'
            ? $query->where('kind', 'poster')->first()
            : ($id ? $query->where('kind', $kind)->findOrFail($id) : null);

        if ($action === 'remove') {
            abort_unless($item, 404);
            DB::transaction(fn () => $item->delete());
            $this->deleteStoredFile($item->storage_path);

            return;
        }

        $newPath = $image?->store('content', 'local');
        if ($image && ! $newPath) {
            throw new RuntimeException('The uploaded image could not be saved.');
        }

        $oldPath = $item?->storage_path;

        try {
            DB::transaction(function () use ($item, $kind, $title, $body, $image, $newPath): void {
                $content = $item ?? new SiteContent();
                $content->kind = $kind;
                $content->title = $title;
                $content->body = $body;

                if ($image && $newPath) {
                    $content->mime = $image->getMimeType();
                    $content->media = null;
                    $content->storage_path = $newPath;
                }

                $content->save();
            });
        } catch (Throwable $exception) {
            if ($newPath) {
                $this->deleteStoredFile($newPath);
            }

            throw $exception;
        }

        if ($newPath && $oldPath && $oldPath !== $newPath) {
            $this->deleteStoredFile($oldPath);
        }
    }

    private function deleteStoredFile(?string $path): void
    {
        if ($path && Storage::disk('local')->exists($path)
            && ! Storage::disk('local')->delete($path)) {
            throw new RuntimeException('A replaced content image could not be removed from storage.');
        }
    }
}
