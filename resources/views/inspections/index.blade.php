<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mural Inspections
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Success Message -->
            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Inspection Records -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-lg font-semibold">
                            Inspection Register
                        </h3>

                        <a href="{{ route('inspections.create') }}"
                           class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            + New Inspection
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full border-collapse">
                            <thead>
                                <tr class="bg-gray-100 text-left">
                                    <th class="p-3 border">Date</th>
                                    <th class="p-3 border">Mural Code</th>
                                    <th class="p-3 border">Mural Name</th>
                                    <th class="p-3 border">Site Type</th>
                                    <th class="p-3 border">Condition</th>
                                    <th class="p-3 border">Affected Area</th>
                                    <th class="p-3 border">Priority</th>
                                    <th class="p-3 border">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($inspections as $inspection)
                                    <tr class="hover:bg-gray-50">
                                        <td class="p-3 border">
                                            {{ $inspection->inspection_date->format('M d, Y') }}
                                        </td>

                                        <td class="p-3 border">
                                            {{ $inspection->mural_code }}
                                        </td>

                                        <td class="p-3 border">
                                            {{ $inspection->mural_name }}
                                        </td>

                                        <td class="p-3 border">
                                            {{ $inspection->site_type }}
                                        </td>

                                        <td class="p-3 border">
                                            {{ $inspection->condition }}
                                        </td>

                                        <td class="p-3 border">
                                            {{ $inspection->affected_area_percent }}%
                                        </td>

                                        <td class="p-3 border">
                                            <span class="font-semibold
                                                @if ($inspection->follow_up_priority === 'Urgent')
                                                    text-red-600
                                                @elseif ($inspection->follow_up_priority === 'Scheduled')
                                                    text-yellow-600
                                                @else
                                                    text-green-600
                                                @endif">
                                                {{ $inspection->follow_up_priority }}
                                            </span>
                                        </td>

                                        <td class="p-3 border">
                                            <div class="flex flex-wrap gap-2">
                                                <a href="{{ route('inspections.show', $inspection) }}"
                                                   class="text-blue-600 hover:underline">
                                                    View
                                                </a>

                                                <a href="{{ route('inspections.edit', $inspection) }}"
                                                   class="text-indigo-600 hover:underline">
                                                    Edit
                                                </a>

                                                <form action="{{ route('inspections.destroy', $inspection) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Are you sure you want to delete this inspection?');">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="text-red-600 hover:underline">
                                                        Delete
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8"
                                            class="p-6 text-center text-gray-500">
                                            No mural inspections have been recorded yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-6">
                        {{ $inspections->links() }}
                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
