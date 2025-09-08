<?php

namespace App\Services;

use Spatie\Dropbox\Client;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class DropboxService
{
    private $client;

    public function __construct()
    {
        $accessToken = config('dropbox.access_token');
        
        if (!$accessToken) {
            throw new \Exception('Dropbox access token not configured. Please set DROPBOX_ACCESS_TOKEN in your .env file.');
        }
        
        $this->client = new Client($accessToken);
    }

    /**
     * Upload a file to Dropbox
     */
    public function uploadFile(UploadedFile $file, string $path = null): array
    {
        try {
            $fileName = $file->getClientOriginalName();
            $dropboxPath = $path ? "/{$path}/{$fileName}" : "/{$fileName}";
            
            $fileContents = file_get_contents($file->getPathname());
            
            $response = $this->client->upload($dropboxPath, $fileContents, 'overwrite');
            
            return [
                'success' => true,
                'data' => $response,
                'message' => 'File uploaded successfully'
            ];
        } catch (\Exception $e) {
            Log::error('Dropbox upload error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Failed to upload file: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Download a file from Dropbox
     */
    public function downloadFile(string $path): array
    {
        try {
            $fileContents = $this->client->download($path);
            
            return [
                'success' => true,
                'data' => $fileContents,
                'message' => 'File downloaded successfully'
            ];
        } catch (\Exception $e) {
            Log::error('Dropbox download error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Failed to download file: ' . $e->getMessage()
            ];
        }
    }

    /**
     * List files and folders
     */
    public function listContents(string $path = ''): array
    {
        try {
            $response = $this->client->listFolder($path);
            
            return [
                'success' => true,
                'data' => $response['entries'],
                'message' => 'Contents listed successfully'
            ];
        } catch (\Exception $e) {
            Log::error('Dropbox list error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Failed to list contents: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Delete a file from Dropbox
     */
    public function deleteFile(string $path): array
    {
        try {
            $response = $this->client->delete($path);
            
            return [
                'success' => true,
                'data' => $response,
                'message' => 'File deleted successfully'
            ];
        } catch (\Exception $e) {
            Log::error('Dropbox delete error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Failed to delete file: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Create a folder
     */
    public function createFolder(string $path): array
    {
        try {
            $response = $this->client->createFolder($path);
            
            return [
                'success' => true,
                'data' => $response,
                'message' => 'Folder created successfully'
            ];
        } catch (\Exception $e) {
            Log::error('Dropbox create folder error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Failed to create folder: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get file metadata
     */
    public function getMetadata(string $path): array
    {
        try {
            $response = $this->client->getMetadata($path);
            
            return [
                'success' => true,
                'data' => $response,
                'message' => 'Metadata retrieved successfully'
            ];
        } catch (\Exception $e) {
            Log::error('Dropbox metadata error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Failed to get metadata: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get shareable link
     */
    public function getShareableLink(string $path): array
    {
        try {
            $response = $this->client->createSharedLinkWithSettings($path);
            
            return [
                'success' => true,
                'data' => $response,
                'message' => 'Shareable link created successfully'
            ];
        } catch (\Exception $e) {
            Log::error('Dropbox share link error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'Failed to create shareable link: ' . $e->getMessage()
            ];
        }
    }
}
