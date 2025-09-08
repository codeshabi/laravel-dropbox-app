<?php

namespace App\Http\Controllers;

use App\Services\DropboxService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DropboxController extends Controller
{
    private $dropboxService;

    public function __construct(DropboxService $dropboxService)
    {
        $this->dropboxService = $dropboxService;
    }

    /**
     * Show the Dropbox dashboard
     */
    public function index(Request $request)
    {
        $path = $request->get('path', '');
        $contents = $this->dropboxService->listContents($path);
        
        return view('dropbox.index', compact('contents', 'path'));
    }

    /**
     * Upload a file
     */
    public function upload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240', // 10MB max
            'path' => 'nullable|string'
        ]);

        $result = $this->dropboxService->uploadFile(
            $request->file('file'),
            $request->input('path')
        );

        if ($result['success']) {
            return redirect()->back()->with('success', $result['message']);
        }

        return redirect()->back()->with('error', $result['message']);
    }

    /**
     * Download a file
     */
    public function download(Request $request)
    {
        $path = $request->input('path');
        
        if (!$path) {
            return redirect()->back()->with('error', 'File path is required');
        }

        $result = $this->dropboxService->downloadFile($path);

        if ($result['success']) {
            $fileName = basename($path);
            
            return response($result['data'])
                ->header('Content-Type', 'application/octet-stream')
                ->header('Content-Disposition', 'attachment; filename="' . $fileName . '"');
        }

        return redirect()->back()->with('error', $result['message']);
    }

    /**
     * Delete a file
     */
    public function delete(Request $request)
    {
        $path = $request->input('path');
        
        if (!$path) {
            return redirect()->back()->with('error', 'File path is required');
        }

        $result = $this->dropboxService->deleteFile($path);

        if ($result['success']) {
            return redirect()->back()->with('success', $result['message']);
        }

        return redirect()->back()->with('error', $result['message']);
    }

    /**
     * Create a folder
     */
    public function createFolder(Request $request)
    {
        $request->validate([
            'folder_name' => 'required|string|max:255',
            'current_path' => 'nullable|string'
        ]);

        $currentPath = $request->input('current_path', '');
        $folderName = $request->input('folder_name');
        $fullPath = $currentPath ? "{$currentPath}/{$folderName}" : "/{$folderName}";

        $result = $this->dropboxService->createFolder($fullPath);

        if ($result['success']) {
            return redirect()->back()->with('success', $result['message']);
        }

        return redirect()->back()->with('error', $result['message']);
    }

    /**
     * Get shareable link
     */
    public function getShareableLink(Request $request)
    {
        $path = $request->input('path');
        
        if (!$path) {
            return response()->json(['error' => 'File path is required'], 400);
        }

        $result = $this->dropboxService->getShareableLink($path);

        return response()->json($result);
    }

    /**
     * API endpoints
     */
    public function apiList(Request $request)
    {
        $path = $request->get('path', '');
        $result = $this->dropboxService->listContents($path);
        
        return response()->json($result);
    }

    public function apiUpload(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:10240',
            'path' => 'nullable|string'
        ]);

        $result = $this->dropboxService->uploadFile(
            $request->file('file'),
            $request->input('path')
        );

        return response()->json($result);
    }

    public function apiDelete(Request $request)
    {
        $path = $request->input('path');
        
        if (!$path) {
            return response()->json(['success' => false, 'message' => 'File path is required'], 400);
        }

        $result = $this->dropboxService->deleteFile($path);
        
        return response()->json($result);
    }
}
