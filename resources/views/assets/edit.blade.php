<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-right" dir="rtl">
            {{ __('تعديل بيانات الجهاز') }}
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-right">
                
                <form action="{{ route('assets.update', $asset->id) }}" method="POST">
                    @csrf
                    @method('PUT') <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">اسم الجهاز:</label>
                        <input type="text" name="name" value="{{ $asset->name }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">الرقم التسلسلي:</label>
                        <input type="text" name="serial_number" value="{{ $asset->serial_number }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">نوع الجهاز:</label>
                        <select name="type" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                            <option value="Laptop" {{ $asset->type == 'Laptop' ? 'selected' : '' }}>Laptop</option>
                            <option value="Server" {{ $asset->type == 'Server' ? 'selected' : '' }}>Server</option>
                            <option value="Monitor" {{ $asset->type == 'Monitor' ? 'selected' : '' }}>Monitor</option>
                            <option value="Phone" {{ $asset->type == 'Phone' ? 'selected' : '' }}>Phone</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">حالة الجهاز:</label>
                        <select name="status" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                            <option value="available" {{ $asset->status == 'available' ? 'selected' : '' }}>متاح (Available)</option>
                            <option value="under_repair" {{ $asset->status == 'under_repair' ? 'selected' : '' }}>تحت الصيانة (Under Repair)</option>
                            <option value="archived" {{ $asset->status == 'archived' ? 'selected' : '' }}>مؤرشف (Archived)</option>
                        </select>
                    </div>

                    <div class="flex items-center justify-between mt-6">
                        <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">
                            تحديث البيانات
                        </button>
                        <a href="{{ route('assets.index') }}" class="text-blue-500 font-bold">إلغاء</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>