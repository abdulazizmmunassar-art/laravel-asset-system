<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center" dir="rtl">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('إدارة موظفي الشركة والصلاحيات') }}
            </h2>
            <a href="{{ route('assets.employees.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded text-sm">
                + إضافة موظف جديد للشركة
            </a>
        </div>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg text-right">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border text-right">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">الرقم العام</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">اسم الموظف</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">البريد الإلكتروني</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">الصلاحية الحالية</th>
                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">تغيير الصلاحية</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($employees as $employee)
                                <tr>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $employee->id }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-900">{{ $employee->name }}</td>
                                    <td class="px-6 py-4 text-sm text-gray-500">{{ $employee->email }}</td>
                                    <td class="px-6 py-4 text-sm">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $employee->role === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-gray-100 text-gray-800' }}">
                                            {{ $employee->role }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium flex gap-4">
                                        <form action="{{ route('assets.toggle-role', $employee->id) }}" method="POST" onsubmit="return confirm('هل أنت متأكد من تغيير صلاحية هذا الموظف؟');" class="inline">
                                            @csrf
                                            <button type="submit" class="text-blue-600 hover:text-blue-900 font-bold">
                                                {{ $employee->role === 'admin' ? 'تنزيل لموظف' : 'ترقية لـ IT' }}
                                            </button>
                                        </form>

                                        @if($employee->id !== auth()->id())
                                            <form action="{{ route('assets.employees.destroy', $employee->id) }}" method="POST" onsubmit="return confirm('تحذير: حذف الموظف سيقوم بفك كافة عهوده يدوياً وآلياً! هل تريد الاستمرار؟');" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:text-red-900 font-bold">
                                                    حذف نهائي
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>