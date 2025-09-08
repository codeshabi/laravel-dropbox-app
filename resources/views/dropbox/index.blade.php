@extends('layouts.app')

@section('content')
<div x-data="dropboxApp()" class="space-y-6">
    <!-- Header -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold">Dropbox Files</h2>
            <div class="flex space-x-2">
                <button @click="showUploadModal = true" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Upload File
                </button>
                <button @click="showCreateFolderModal = true" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                    Create Folder
                </button>
            </div>
        </div>
        
        <!-- Current Path -->
        <div class="text-sm text-gray-600 mb-4">
            Current Path: <span class="font-mono bg-gray-100 px-2 py-1 rounded">{{ $path ?: '/' }}</span>
        </div>

        <!-- Navigation -->
        @if($path)
            <div class="mb-4">
                <a href="{{ route('dropbox.index') }}" class="text-blue-600 hover:text-blue-800">← Back to Root</a>
                @php
                    $pathParts = explode('/', trim($path, '/'));
                    $currentPath = '';
                @endphp
                @foreach($pathParts as $part)
                    @php $currentPath .= '/' . $part @endphp
                    / <a href="{{ route('dropbox.index', ['path' => trim($currentPath, '/')]) }}" class="text-blue-600 hover:text-blue-800">{{ $part }}</a>
                @endforeach
            </div>
        @endif
    </div>

    <!-- File List -->
    <div class="bg-white rounded-lg shadow">
        @if($contents['success'])
            @if(empty($contents['data']))
                <div class="p-6 text-center text-gray-500">
                    This folder is empty
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Size</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Modified</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($contents['data'] as $item)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="text-sm font-medium text-gray-900">
                                                @if($item['.tag'] === 'folder')
                                                    📁 <a href="{{ route('dropbox.index', ['path' => trim($item['path_lower'], '/')]) }}" class="text-blue-600 hover:text-blue-800">{{ $item['name'] }}</a>
                                                @else
                                                    📄 {{ $item['name'] }}
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ $item['.tag'] === 'folder' ? 'Folder' : 'File' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ isset($item['size']) ? number_format($item['size']) . ' bytes' : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                        {{ isset($item['client_modified']) ? \Carbon\Carbon::parse($item['client_modified'])->format('M d, Y H:i') : '-' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                        @if($item['.tag'] === 'file')
                                            <form method="POST" action="{{ route('dropbox.download') }}" class="inline">
                                                @csrf
                                                <input type="hidden" name="path" value="{{ $item['path_lower'] }}">
                                                <button type="submit" class="text-blue-600 hover:text-blue-900">Download</button>
                                            </form>
                                            <button @click="shareFile('{{ $item['path_lower'] }}')" class="text-green-600 hover:text-green-900">Share</button>
                                        @endif
                                        <button @click="deleteItem('{{ $item['path_lower'] }}')" class="text-red-600 hover:text-red-900">Delete</button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        @else
            <div class="p-6 text-center text-red-500">
                {{ $contents['message'] }}
            </div>
        @endif
    </div>

    <!-- Upload Modal -->
    <div x-show="showUploadModal" x-cloak class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Upload File</h3>
                <form method="POST" action="{{ route('dropbox.upload') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="path" value="{{ $path }}">
                    <div class="mb-4">
                        <input type="file" name="file" required class="w-full border rounded px-3 py-2">
                    </div>
                    <div class="flex justify-end space-x-2">
                        <button type="button" @click="showUploadModal = false" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Create Folder Modal -->
    <div x-show="showCreateFolderModal" x-cloak class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Create Folder</h3>
                <form method="POST" action="{{ route('dropbox.create-folder') }}">
                    @csrf
                    <input type="hidden" name="current_path" value="{{ $path }}">
                    <div class="mb-4">
                        <input type="text" name="folder_name" placeholder="Folder name" required class="w-full border rounded px-3 py-2">
                    </div>
                    <div class="flex justify-end space-x-2">
                        <button type="button" @click="showCreateFolderModal = false" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
                        <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Create</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Share Link Modal -->
    <div x-show="showShareModal" x-cloak class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Shareable Link</h3>
                <div class="mb-4">
                    <input type="text" x-model="shareLink" readonly class="w-full border rounded px-3 py-2 bg-gray-100">
                </div>
                <div class="flex justify-end space-x-2">
                    <button type="button" @click="copyShareLink()" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Copy Link</button>
                    <button type="button" @click="showShareModal = false" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Close</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function dropboxApp() {
    return {
        showUploadModal: false,
        showCreateFolderModal: false,
        showShareModal: false,
        shareLink: '',
       


        deleteItem(path) {
            if (confirm('Are you sure you want to delete this item?')) {
                fetch('{{ route("dropbox.delete") }}', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ path: path })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        location.reload();
                    } else {
                        alert('Error: ' + data.message);
                    }
                });
            }
        },

        shareFile(path) {
            fetch('{{ route("dropbox.share") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ path: path })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.shareLink = data.data.url;
                    this.showShareModal = true;
                } else {
                    alert('Error: ' + data.message);
                }
            });
        },

        copyShareLink() {
            navigator.clipboard.writeText(this.shareLink).then(() => {
                alert('Link copied to clipboard!');
            });
        }
    }
}
</script>

<style>
[x-cloak] { display: none !important; }
</style>
@endsection