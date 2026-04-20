<x-app-layout title="Settings">
<div class="pt-4 max-w-2xl mx-auto">
    <h2 class="text-xl font-bold text-gray-800 mb-5">Clinic Settings</h2>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            <div class="flex items-center gap-5 pb-4 border-b">
                @php $logo = $settings['clinic_logo'] ?? null; @endphp
                @if($logo)
                    <img src="{{ Storage::url($logo) }}" class="h-16 w-16 rounded-xl object-cover border border-gray-200">
                @else
                    <div class="h-16 w-16 rounded-xl bg-blue-100 flex items-center justify-center text-blue-600 text-2xl">
                        <i class="fas fa-tooth"></i>
                    </div>
                @endif
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Clinic Logo</label>
                    <input type="file" name="logo" accept="image/*" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG. Max 2MB.</p>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Clinic Name <span class="text-red-500">*</span></label>
                    <input type="text" name="clinic_name" value="{{ old('clinic_name', $settings['clinic_name'] ?? '') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500" required>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input type="text" name="clinic_phone" value="{{ old('clinic_phone', $settings['clinic_phone'] ?? '') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="clinic_email" value="{{ old('clinic_email', $settings['clinic_email'] ?? '') }}" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Currency</label>
                    <input type="text" name="currency" value="{{ old('currency', $settings['currency'] ?? 'USD') }}" placeholder="USD" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Currency Symbol</label>
                    <input type="text" name="currency_symbol" value="{{ old('currency_symbol', $settings['currency_symbol'] ?? '$') }}" placeholder="$" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <textarea name="clinic_address" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">{{ old('clinic_address', $settings['clinic_address'] ?? '') }}</textarea>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Working Hours</label>
                <input type="text" name="clinic_hours" value="{{ old('clinic_hours', $settings['clinic_hours'] ?? '') }}" placeholder="Mon-Sat: 9:00 AM - 6:00 PM" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500">
            </div>
            <div class="flex justify-end pt-2">
                <button type="submit" class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">
                    <i class="fas fa-save mr-2"></i>Save Settings
                </button>
            </div>
        </form>
    </div>
</div>
</x-app-layout>
