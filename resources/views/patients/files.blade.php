<x-app-layout title="Patient Files">
<div class="pt-4">
    <div class="flex items-center gap-3 mb-5">
        <a href="{{ route('patients.show',$patient) }}" class="text-gray-400 hover:text-gray-600"><i class="fas fa-arrow-left"></i></a>
        <h2 class="text-xl font-bold text-gray-800">Files — {{ $patient->full_name }}</h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        {{-- Upload Form --}}
        <div class="bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-700 mb-4">Upload File</h3>
            <form action="{{ route('patient-files.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <input type="hidden" name="patient_id" value="{{ $patient->id }}">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">File Type <span class="text-red-500">*</span></label>
                    <select name="file_type" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                        <option value="xray">X-Ray</option>
                        <option value="report">Report</option>
                        <option value="image">Image</option>
                        <option value="other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">File <span class="text-red-500">*</span></label>
                    <input type="file" name="file" accept=".jpg,.jpeg,.png,.pdf,.dcm" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>
                    <p class="text-xs text-gray-400 mt-1">Max 10MB. Formats: JPG, PNG, PDF, DCM</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                    <textarea name="description" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                </div>
                <button type="submit" class="w-full py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">
                    <i class="fas fa-upload mr-2"></i>Upload File
                </button>
            </form>
        </div>

        {{-- Files List --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-5">
            <h3 class="font-semibold text-gray-700 mb-4">Uploaded Files ({{ $files->count() }})</h3>
            @if($files->isEmpty())
                <div class="text-center py-12 text-gray-400">
                    <i class="fas fa-folder-open text-4xl mb-3 block"></i>
                    <p>No files uploaded yet.</p>
                </div>
            @else
            <div class="space-y-3">
                @foreach($files as $file)
                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                    <div class="flex items-center gap-3">
                        <div class="h-10 w-10 rounded-lg flex items-center justify-center text-lg
                            {{ $file->file_type==='xray'?'bg-blue-100 text-blue-600':($file->file_type==='report'?'bg-green-100 text-green-600':($file->file_type==='image'?'bg-purple-100 text-purple-600':'bg-gray-100 text-gray-600')) }}">
                            <i class="fas {{ $file->file_type==='xray'?'fa-x-ray':($file->file_type==='image'?'fa-image':'fa-file-alt') }}"></i>
                        </div>
                        <div>
                            <div class="font-medium text-sm text-gray-800">{{ $file->file_name }}</div>
                            <div class="text-xs text-gray-500">
                                {{ ucfirst($file->file_type) }} &bull; {{ $file->file_size_formatted }} &bull; {{ $file->created_at->format('M d, Y') }}
                                &bull; by {{ $file->uploader->name }}
                            </div>
                            @if($file->description)<div class="text-xs text-gray-400 mt-0.5">{{ $file->description }}</div>@endif
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('patient-files.download',$file) }}" class="text-blue-600 hover:text-blue-800 text-sm" title="Download"><i class="fas fa-download"></i></a>
                        <form action="{{ route('patient-files.destroy',$file) }}" method="POST" onsubmit="return confirm('Delete this file?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm"><i class="fas fa-trash"></i></button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
            @endif
        </div>
    </div>
</div>
</x-app-layout>
