<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight text-right" dir="rtl">
            {{ __('إضافة موظف جديد للشركة') }}
        </h2>
    </x-slot>

    <div class="py-12" dir="rtl">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-right">
                
                <form action="{{ route('assets.employees.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">اسم الموظف كلاً كاملاً:</label>
                        <input type="text" name="name" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">البريد الإلكتروني الوظيفي:</label>
                        <input type="email" name="email" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">كلمة المرور الافتراضية:</label>
                        <input type="password" name="password" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" placeholder="لا تقل عن 8 خانات" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700 text-sm font-bold mb-2">تحديد الصلاحية في النظام:</label>
                        <select name="role" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" required>
                            <option value="user">موظف عادي (مستلم عهد فقط)</option>
                            <option value="admin">مسؤول IT (صلاحيات تحكم كاملة)</option>
                        </select>
                    </div>

                    <div class="flex items-center justify-between mt-6">
                        <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded">
                            حفظ وإضافة الموظف 👥
                        </button>
                        <a href="{{ route('assets.employees') }}" class="text-blue-500 font-bold">إلغاء</a>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>