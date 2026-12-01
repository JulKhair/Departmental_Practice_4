<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Inspection Details
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <h3 class="text-lg font-semibold mb-6">
                        {{ $inspection->mural_name }}
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div>
                            <p class="text-sm text-gray-500">Mural Code</p>
                            <p class="font-medium">{{ $inspection->mural_code }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Site Type</p>
                            <p class="font-medium">{{ $inspection->site_type }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Inspection Date</p>
                            <p class="font-medium">
                                {{ $inspection->inspection_date->format('F d, Y') }}
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Condition</p>
                            <p class="font-medium">{{ $inspection->condition }}</p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Affected Area</p>
                            <p class="font-medium">
                                {{ $inspection->affected_area_percent }}%
                            </p>
                        </div>

                        <div>
                            <p class="text-sm text-gray-500">Follow-up Priority</p>

                            <p class="font-bold
                                @if ($inspection->follow_up_priority === 'Urgent')
                                    text-red-600
                                @elseif ($inspection->follow_up_priority === 'Scheduled')
                                    text-yellow-600
                                @else
                                    text-green-600
                                @endif">
                                {{ $inspection->follow_up_priority }}
                            </p>
                        </div>

                    </div>

                    <div class="mt-6">
                        <p class="text-sm text-gray-500">Inspection Notes</p>

                        <div class="mt-2 p-4 bg-gray-50 rounded-md whitespace-pre-line">
                            {{ $inspection->inspection_notes }}
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-4 mt-8">

                        <a href="{{ route('inspections.index') }}"
                           class="text-gray-600 hover:text-gray-900 underline">
                            Back
                        </a>

                        <a href="{{ route('inspections.edit', $inspection) }}"
                           class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700">
                            Edit Inspection
                        </a>

                    </div>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
