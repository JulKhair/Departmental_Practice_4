<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Mural Inspection Reports
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-lg font-semibold mb-6">
                        Inspection Reports
                    </h3>


                    <!-- Dedicated Report Shortcuts -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">

                        <!-- Inspection Register -->
                        <a href="{{ route('reports.index') }}"
                            class="p-4 border rounded-md hover:bg-gray-50">
                            <h4 class="font-semibold text-gray-800">
                                Inspection Register
                            </h4>
                            <p class="text-sm text-gray-500 mt-1">
                                View all recorded mural inspections.
                            </p>
                        </a>

                        <!-- Urgent Follow-up Report -->
                        <a href="{{ route('reports.index', ['priority' => 'Urgent']) }}"
                            class="p-4 border rounded-md hover:bg-gray-50">
                            <h4 class="font-semibold text-red-600">
                                Urgent Follow-up Report
                            </h4>
                            <p class="text-sm text-gray-500 mt-1">
                                View inspections requiring urgent attention.
                            </p>
                        </a>

                        <!-- Mural Inspection History -->
                        <a href="#mural-history"
                            class="p-4 border rounded-md hover:bg-gray-50">
                            <h4 class="font-semibold text-gray-800">
                                Mural Inspection History
                            </h4>
                            <p class="text-sm text-gray-500 mt-1">
                                Find the inspection history of a specific mural.
                            </p>
                        </a>

                    </div>


                    <!-- Mural Inspection History Search -->
                    <div id="mural-history" class="mb-8 p-5 border rounded-md bg-gray-50">

                        <h4 class="font-semibold text-gray-800">
                            Mural Inspection History
                        </h4>

                        <p class="text-sm text-gray-500 mt-1 mb-4">
                            Enter a mural code to view all its recorded inspections.
                        </p>

                        <form method="GET" action="{{ route('reports.index') }}"
                            class="flex flex-col sm:flex-row gap-3">

                            <x-text-input
                                id="history_mural_code"
                                name="mural_code"
                                type="text"
                                class="block w-full"
                                :value="request('mural_code')"
                                placeholder="Enter mural code, e.g. MUR-001"
                                required />

                            <x-primary-button>
                                View History
                            </x-primary-button>

                        </form>

                    </div>


                    <!-- Report Filters -->
                    <form method="GET" action="{{ route('reports.index') }}"
                        class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

                        <!-- Site Type -->
                        <div>
                            <x-input-label for="site_type" value="Site Type" />

                            <select
                                id="site_type"
                                name="site_type"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">All Site Types</option>

                                @foreach (['Park', 'School', 'Public Market', 'Community Center'] as $site)
                                <option value="{{ $site }}"
                                    @selected(request('site_type')===$site)>
                                    {{ $site }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Priority -->
                        <div>
                            <x-input-label for="priority" value="Follow-up Priority" />

                            <select
                                id="priority"
                                name="priority"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">All Priorities</option>

                                @foreach (['Urgent', 'Scheduled', 'Routine'] as $priority)
                                <option value="{{ $priority }}"
                                    @selected(request('priority')===$priority)>
                                    {{ $priority }}
                                </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Mural Code -->
                        <div>
                            <x-input-label for="mural_code" value="Mural Code" />

                            <x-text-input
                                id="mural_code"
                                name="mural_code"
                                type="text"
                                class="mt-1 block w-full"
                                :value="request('mural_code')"
                                placeholder="e.g. MUR-001" />
                        </div>

                        <!-- Filter Buttons -->
                        <div class="flex items-end gap-2">
                            <x-primary-button>
                                Apply Filters
                            </x-primary-button>

                            <a href="{{ route('reports.index') }}"
                                class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-100">
                                Reset
                            </a>
                        </div>

                    </form>

                    <!-- Export Buttons -->
                    <div class="flex flex-wrap gap-3 mb-6">

                        <a href="{{ route('reports.pdf', request()->query()) }}"
                            class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700">
                            Export PDF
                        </a>

                        <a href="{{ route('reports.csv', request()->query()) }}"
                            class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700">
                            Export CSV
                        </a>

                    </div>

                    <!-- Report Table -->
                    <div class="overflow-x-auto">
                        <table class="min-w-full border-collapse">

                            <thead>
                                <tr class="bg-gray-100 text-left">
                                    <th class="p-3 border">Mural Code</th>
                                    <th class="p-3 border">Mural Name</th>
                                    <th class="p-3 border">Site Type</th>
                                    <th class="p-3 border">Inspection Date</th>
                                    <th class="p-3 border">Condition</th>
                                    <th class="p-3 border">Affected Area</th>
                                    <th class="p-3 border">Priority</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($inspections as $inspection)
                                <tr class="hover:bg-gray-50">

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
                                        {{ $inspection->inspection_date->format('M d, Y') }}
                                    </td>

                                    <td class="p-3 border">
                                        {{ $inspection->condition }}
                                    </td>

                                    <td class="p-3 border">
                                        {{ $inspection->affected_area_percent }}%
                                    </td>

                                    <td class="p-3 border font-semibold
                                            @if ($inspection->follow_up_priority === 'Urgent')
                                                text-red-600
                                            @elseif ($inspection->follow_up_priority === 'Scheduled')
                                                text-yellow-600
                                            @else
                                                text-green-600
                                            @endif">
                                        {{ $inspection->follow_up_priority }}
                                    </td>

                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7"
                                        class="p-6 text-center text-gray-500">
                                        No inspection records match the selected filters.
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