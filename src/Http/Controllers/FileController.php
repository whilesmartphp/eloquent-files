<?php

namespace Whilesmart\Files\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Whilesmart\Files\Enums\HookAction;
use Whilesmart\Files\Events\FileDeletedEvent;
use Whilesmart\Files\Events\FileUploadedEvent;
use Whilesmart\Files\Interfaces\FileControllerInterface;
use Whilesmart\Files\Models\File;
use Whilesmart\Files\Traits\HasMiddlewareHooks;

class FileController extends ApiController implements FileControllerInterface
{
    use HasMiddlewareHooks;

    public function index(Request $request): JsonResponse
    {
        $request = $this->runBeforeHooks($request, HookAction::LIST);

        $user = $request->user();
        $perPage = $request->input('per_page', 20);

        $files = File::ownedBy($user)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        $response = $this->success($files);

        return $this->runAfterHooks($request, $response, HookAction::LIST);
    }

    public function store(Request $request): JsonResponse
    {
        $request = $this->runBeforeHooks($request, HookAction::UPLOAD);

        $maxSize = config('files.max_size', 5120);
        $allowedMimes = config('files.allowed_mimes', 'image');

        $request->validate([
            'file' => "required|{$allowedMimes}|max:{$maxSize}",
        ]);

        $uploadedFile = $request->file('file');
        $user = $request->user();
        $disk = config('files.disk', 'public');
        $uploadPath = config('files.upload_path', 'uploads');

        $filename = uniqid('upload_').'_'.time().'.'.$uploadedFile->getClientOriginalExtension();
        $path = $uploadedFile->storeAs("{$uploadPath}/{$user->id}", $filename, $disk);

        $metadata = [];
        if (str_starts_with($uploadedFile->getMimeType(), 'image/')) {
            $imageSize = getimagesize($uploadedFile->getRealPath());
            if ($imageSize) {
                $metadata['width'] = $imageSize[0];
                $metadata['height'] = $imageSize[1];
            }
        }

        $file = File::create([
            'owner_id' => $user->id,
            'owner_type' => get_class($user),
            'filename' => $filename,
            'original_name' => $uploadedFile->getClientOriginalName(),
            'path' => $path,
            'disk' => $disk,
            'mime_type' => $uploadedFile->getMimeType(),
            'size' => $uploadedFile->getSize(),
            'metadata' => $metadata ?: null,
        ]);

        FileUploadedEvent::dispatch($file, $user);

        $response = $this->success($file, 'File uploaded successfully', 201);

        return $this->runAfterHooks($request, $response, HookAction::UPLOAD);
    }

    public function show(File $file, Request $request): JsonResponse
    {
        $request = $this->runBeforeHooks($request, HookAction::SHOW);

        if (! $file->isOwnedBy($request->user())) {
            return $this->failure('Unauthorized', 403);
        }

        $response = $this->success($file);

        return $this->runAfterHooks($request, $response, HookAction::SHOW);
    }

    public function destroy(File $file, Request $request): JsonResponse
    {
        $request = $this->runBeforeHooks($request, HookAction::DELETE);

        $user = $request->user();

        if (! $file->isOwnedBy($user)) {
            return $this->failure('Unauthorized to delete this file', 403);
        }

        $fileId = $file->id;
        $filePath = $file->path;

        $file->deleteFile();

        FileDeletedEvent::dispatch($fileId, $filePath, $user);

        $response = $this->success(null, 'File deleted successfully');

        return $this->runAfterHooks($request, $response, HookAction::DELETE);
    }
}
