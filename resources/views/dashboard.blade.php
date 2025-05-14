<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @role('admin')
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6 mb-4">
                    <h3 class="text-lg font-bold">Admin Modules</h3>
                    <ul class="list-disc ml-6">
                        <li><a href="#">Manage Users</a></li>
                        <li><a href="#">View All Tasks</a></li>
                        <li><a href="#">Admin Settings</a></li>
                    </ul>
                </div>
            @endrole

            @role('user')
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold">User Modules</h3>
                    <ul class="list-disc ml-6">
                        <li><a href="#">My Tasks</a></li>
                        <li><a href="#">Submit Work</a></li>
                    </ul>
                </div>
            @endrole
        </div>
    </div>
</x-app-layout>
