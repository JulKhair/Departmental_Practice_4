<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Mural Inspection
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('inspections.update', $inspection) }}">
                        @csrf
                        @method('PUT')

                        <!-- Mural Code -->
                        <div>
                            <x-input-label for="mural_code" value="Mural Code" />
                            <x-text-input
                                id="mural_code"
                                name="mural_code"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('mural_code', $inspection->mural_code)"
                                required
                            />
                            <x-input-error :messages="$errors->get('mural_code')" class="mt-2" />
                        </div>

                        <!-- Mural Name -->
                        <div class="mt-4">
                            <x-input-label for="mural_name" value="Mural Name" />
                            <x-text-input
                                id="mural_name"
                                name="mural_name"
                                type="text"
                                class="mt-1 block w-full"
                                :value="old('mural_name', $inspection->mural_name)"
                                required
                            />
                            <x-input-error :messages="$errors->get('mural_name')" class="mt-2" />
                        </div>

                        <!-- Site Type -->
                        <div class="mt-4">
                            <x-input-label for="site_type" value="Site Type" />

                            <select
                                id="site_type"
                                name="site_type"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            >
                                <option value="">Select a site type</option>

                                @foreach (['Park', 'School', 'Public Market', 'Community Center'] as $site)
                                    <option value="{{ $site }}"
                                        @selected(old('site_type', $inspection->site_type) === $site)>
                                        {{ $site }}
                                    </option>
                                @endforeach
                            </select>

                            <x-input-error :messages="$errors->get('site_type')" class="mt-2" />
                        </div>

                        <!-- Inspection Date -->
                        <div class="mt-4">
                            <x-input-label for="inspection_date" value="Inspection Date" />
                            <x-text-input
                                id="inspection_date"
                                name="inspection_date"
                                type="date"
                                class="mt-1 block w-full"
                                :value="old('inspection_date', $inspection->inspection_date->format('Y-m-d'))"
                                max="{{ now()->toDateString() }}"
                                required
                            />
                            <x-input-error :messages="$errors->get('inspection_date')" class="mt-2" />
                        </div>

                        <!-- Condition -->
                        <div class="mt-4">
                            <x-input-label for="condition" value="Mural Condition" />

                            <select
                                id="condition"
                                name="condition"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            >
                                <option value="">Select a condition</option>

                                @foreach (['Good', 'Faded', 'Peeling', 'Damaged'] as $condition)
                                    <option value="{{ $condition }}"
                                        @selected(old('condition', $inspection->condition) === $condition)>
                                        {{ $condition }}
                                    </option>
                                @endforeach
                            </select>

                            <x-input-error :messages="$errors->get('condition')" class="mt-2" />
                        </div>

                        <!-- Affected Area -->
                        <div class="mt-4">
                            <x-input-label for="affected_area_percent" value="Affected Area (%)" />
                            <x-text-input
                                id="affected_area_percent"
                                name="affected_area_percent"
                                type="number"
                                min="0"
                                max="100"
                                class="mt-1 block w-full"
                                :value="old('affected_area_percent', $inspection->affected_area_percent)"
                                required
                            />
                            <x-input-error :messages="$errors->get('affected_area_percent')" class="mt-2" />
                        </div>

                        <!-- Inspection Notes -->
                        <div class="mt-4">
                            <x-input-label for="inspection_notes" value="Inspection Notes" />

                            <textarea
                                id="inspection_notes"
                                name="inspection_notes"
                                rows="4"
                                class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required
                            >{{ old('inspection_notes', $inspection->inspection_notes) }}</textarea>

                            <x-input-error :messages="$errors->get('inspection_notes')" class="mt-2" />
                        </div>

                        <!-- Actions -->
                        <div class="flex items-center justify-end gap-4 mt-6">
                            <a
                                href="{{ route('inspections.index') }}"
                                class="text-gray-600 hover:text-gray-900 underline"
                            >
                                Cancel
                            </a>

                            <x-primary-button>
                                Update Inspection
                            </x-primary-button>
                        </div>

                    </form>

                </div>
            </div>

        </div>
    </div>
</x-app-layout>
