<x-app-layout>
   <x-slot name="header">
        <div class="flex justify-between items-center" dir="rtl">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('نظام إدارة الأصول التقنية - لوحة التحكم') }}
            </h2>
            <div class="flex gap-2">
                @if(auth()->user()->role === 'admin')
                    <a href="{{ route('assets.assign.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded text-sm">
                        🔄 تخصيص عُهدة لموظف
                    </a>
                    <a href="{{ route('assets.employees') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded text-sm">
                        👥 إدارة الموظفين
                    </a>
                    <a href="{{ route('assets.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                        + إضافة جهاز جديد
                    </a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg text-right">
                    {{ session('success') }}
                </div>
            @endif
            @if(auth()->user()->role === 'admin')
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6" dir="rtl">
                
                <div class="bg-white p-6 rounded-lg shadow border-r-4 border-blue-500 text-right">
                    <p class="text-gray-500 text-sm font-medium uppercase">إجمالي الأجهزة</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalAssets }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow border-r-4 border-green-500 text-right">
                    <p class="text-gray-500 text-sm font-medium uppercase">الأجهزة المتاحة بالمخزن</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $availableAssets }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow border-r-4 border-yellow-500 text-right">
                    <p class="text-gray-500 text-sm font-medium uppercase">أجهزة تحت الصيانة</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $repairAssets }}</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow border-r-4 border-purple-500 text-right">
                    <p class="text-gray-500 text-sm font-medium uppercase">عدد الموظفين مسجلي العهد</p>
                    <p class="text-3xl font-bold text-gray-800 mt-2">{{ $totalEmployees }}</p>
                </div>

            </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border text-right">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">رقم الجهاز</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">اسم الجهاز</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">الرقم التسلسلي</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">النوع</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">الحالة</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">إجراءات</th>
                            </tr>
                        </thead>
                       <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($assets as $asset)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $asset->id }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $asset->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $asset->serial_number }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                            {{ $asset->type }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                            @if($asset->assignments->sortByDesc('id')->first())
                                            <span class="text-indigo-600 font-bold">👤 عُهدة: {{ $asset->assignments->sortByDesc('id')->first()->user->name }}</span>                                        @else
                                            <span class="text-gray-400 italic">📦 في المخزن</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 text-sm">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                            {{ $asset->status === 'available' ? 'bg-green-100 text-green-800' : ($asset->status === 'under_repair' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                                            {{ $asset->status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium flex gap-2">
                                    @if(auth()->user()->role === 'admin')
                                        <a href="{{ route('assets.edit', $asset->id) }}" class="text-yellow-600 hover:text-yellow-900 font-bold">تعديل</a>
                                        
                                        @if($asset->assignments && $asset->assignments->isNotEmpty())
                                            <form action="{{ route('assets.unassign', $asset->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من إلغاء عهدة هذا الجهاز وإعادته للمخزن؟');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-orange-600 hover:text-orange-900 font-bold">إلغاء العهدة</button>
                                            </form>
                                        @endif

                                        <form action="{{ route('assets.destroy', $asset->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من حذف هذا الجهاز نهائياً؟');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 font-bold">حذف</button>
                                        </form>
                                    @else
                                        <span class="text-gray-400">عرض فقط</span>
                                    @endif
                                </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-4 text-sm text-gray-500 text-center">لا توجد أجهزة مسجلة حالياً.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>