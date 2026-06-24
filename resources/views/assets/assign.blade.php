<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-right" dir="rtl">
            {{ __('تسليم وتخصيص عُهدة جديدة') }}
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-right">
                
                <form action="{{ route('assets.assign.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">اختر الموظف المستلم:</label>
                        <select name="user_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                            <option value="">-- حدد الموظف من القائمة --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">اختر الجهاز المراد تسليمه:</label>
                        <select name="asset_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                            <option value="">-- حدد الجهاز المتاح بالمخزن --</option>
                            @foreach($assets as $asset)
                                <option value="{{ $asset->id }}">{{ $asset->name }} - S/N: {{ $asset->serial_number }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center justify-between mt-6">
                        <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">
                            إتمام تخصيص العُهدة 🔒
                        </button>
                        <a href="{{ route('assets.index') }}" class="text-blue-500 font-bold">إلغاء</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>