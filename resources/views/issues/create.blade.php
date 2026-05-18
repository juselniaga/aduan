<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-sky-700">Issue Baru</p>
                <h1 class="mt-1 text-2xl font-semibold text-gray-950">Daftar Issue</h1>
            </div>
            <a href="{{ route('issues.index') }}" class="inline-flex justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">
                Back to Issues
            </a>
        </div>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-[1fr_22rem]">
        <form method="POST" action="{{ route('issues.store') }}" enctype="multipart/form-data" class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm" x-data="{ submitting: false, files: [] }" @submit="submitting = true">
            @csrf

            @if ($errors->any())
                <x-alert tone="warning">
                    Sila pastikan semua medan yang diperlukan telah diisi dengan betul.
                </x-alert>
            @endif

            <div class="mt-6 grid gap-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <x-input-label for="title" value="Tajuk Issue" />
                    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title')" placeholder="Short summary of the issue" />
                    <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    <p class="mt-1 text-xs text-gray-500">Maximum 150 characters.</p>
                </div>

                <div>
                    <x-input-label for="system_name" value="Nama Sistem" />
                    <x-text-input id="system_name" name="system_name" type="text" class="mt-1 block w-full" :value="old('system_name')" placeholder="Example: Finance Portal" />
                    <x-input-error :messages="$errors->get('system_name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="user_role" value="Peranan Anda dalam sistem" />
                    <x-text-input id="user_role" name="user_role" type="text" class="mt-1 block w-full" :value="old('user_role')" placeholder="Example: Approver" />
                    <x-input-error :messages="$errors->get('user_role')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="category" value="Kategori" />
                    <x-form-select id="category" name="category_id" class="mt-1">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id') === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </x-form-select>
                    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="priority" value="Priority/keutamaan" />
                    <x-form-select id="priority" name="priority" class="mt-1">
                        <option value="medium" @selected(old('priority', 'medium') === 'medium')>Sederhana</option>
                        <option value="low" @selected(old('priority') === 'low')>Rendah</option>
                        <option value="high" @selected(old('priority') === 'high')>Tinggi</option>
                        <option value="critical" @selected(old('priority') === 'critical')>Kritis  </option>
                    </x-form-select>
                    <x-input-error :messages="$errors->get('priority')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="affected_module" value="Sistem atau modul yang terkesan" />
                    <x-text-input id="affected_module" name="affected_module" type="text" class="mt-1 block w-full" :value="old('affected_module')" placeholder="Example: Monthly report export" />
                    <x-input-error :messages="$errors->get('affected_module')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="description" value="Deskription/Keterangan" />
                    <x-form-textarea id="description" name="description" rows="6" class="mt-1" placeholder="Describe what happened, what you clicked, and what error you saw.">{{ old('description') }}</x-form-textarea>
                    <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    <p class="mt-1 text-xs text-gray-500">Minimum 10 characters.</p>
                </div>

                <div>
                    <x-input-label for="expected_result" value="Hasil yang diharapkan" />
                    <x-form-textarea id="expected_result" name="expected_result" rows="4" class="mt-1">{{ old('expected_result') }}</x-form-textarea>
                    <x-input-error :messages="$errors->get('expected_result')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="actual_result" value="Hasil Sebenar" />
                    <x-form-textarea id="actual_result" name="actual_result" rows="4" class="mt-1">{{ old('actual_result') }}</x-form-textarea>
                    <x-input-error :messages="$errors->get('actual_result')" class="mt-2" />
                </div>

                <div class="md:col-span-2">
                    <x-input-label for="attachments" value="Attachment/Lampiran" />
                    <input id="attachments" name="attachments[]" type="file" multiple class="mt-1 block w-full rounded-md border border-dashed border-gray-300 bg-gray-50 px-4 py-6 text-sm text-gray-600 file:mr-4 file:rounded-md file:border-0 file:bg-sky-700 file:px-3 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-sky-800" @change="files = Array.from($event.target.files).map(file => file.name)">
                    <p class="mt-1 text-xs text-gray-500">Images and PDF files only, up to 5 MB each.</p>
                    <template x-if="files.length">
                        <ul class="mt-3 space-y-1 text-sm text-gray-600">
                            <template x-for="file in files" :key="file">
                                <li x-text="file"></li>
                            </template>
                        </ul>
                    </template>
                    <x-input-error :messages="$errors->get('attachments.*')" class="mt-2" />
                </div>
            </div>

            <div class="mt-6 flex flex-col gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:items-center sm:justify-end">
                <a href="{{ route('issues.index') }}" class="inline-flex justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50">Cancel</a>
                <button type="submit" class="inline-flex justify-center rounded-md bg-sky-700 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-800 disabled:cursor-not-allowed disabled:bg-sky-300" :disabled="submitting">
                <span x-show="! submitting">Register Issue</span>
                    <span x-show="submitting">Submitting...</span>
                </button>
            </div>
        </form>

        <aside class="space-y-6">
            <section class="rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-base font-semibold text-gray-950">Laporan issue yang baik meliputi</h2>
                <div class="mt-4 space-y-3 text-sm text-gray-600">
                    <p>judul yang jelas, nama sistem, modul yang terpengaruh, dan apa yang Anda harapkan terjadi.</p>
                    <p>Screenhots berguna ketika pesan error atau nilai yang salah muncul di layar.</p>
                    <p>Pilih tingkat tinggi atau kritis hanya ketika pekerjaan terhenti atau akurasi data berada dalam bahaya.</p>
                </div>
            </section>
        </aside>
    </div>
</x-app-layout>
