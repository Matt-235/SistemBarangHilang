<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-4">

            <div>

                <div class="inline-flex items-center gap-2 px-3 py-1.5 md:px-4 md:py-2 bg-blue-400 border-4 border-black rounded-full font-black shadow-[4px_4px_0px_#000] mb-3 text-sm md:text-base">
                    <svg class="w-4 h-4 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit Report
                </div>

                <h2 class="text-3xl md:text-4xl font-black tracking-tight text-black">
                    Edit Laporan
                </h2>

                <p class="font-bold text-gray-700 mt-2 text-sm md:text-base">
                    Perbarui informasi laporan barang Anda.
                </p>

            </div>

            <a href="{{ route('user.dashboard') }}"
               class="inline-flex items-center px-5 py-2.5 md:px-6 md:py-3 bg-white border-4 border-black rounded-2xl font-black shadow-[5px_5px_0px_#000]
               hover:-translate-y-1 hover:translate-x-1 transition-all duration-200 text-sm md:text-base">
                <svg class="w-4 h-4 md:w-5 md:h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Kembali
            </a>

        </div>
    </x-slot>

    <div class="py-6 md:py-10 px-4 sm:px-6 lg:px-8 bg-[#f6f6f6] min-h-screen overflow-hidden relative">

        <!-- Floating Decorations -->
        <div class="fixed top-24 left-10 w-28 h-28 bg-yellow-300 border-4 border-black rounded-3xl rotate-12 z-50 hidden xl:block"></div>

        <div class="fixed bottom-10 right-10 w-40 h-40 bg-pink-300 border-4 border-black rounded-full z-50 hidden xl:block"></div>

        <div class="fixed top-1/2 right-20 w-16 h-16 bg-lime-300 border-4 border-black rounded-2xl rotate-12 z-50 hidden xl:block"></div>

        <div class="fixed bottom-40 left-20 w-20 h-20 bg-red-400 border-4 border-black rounded-full z-50 hidden xl:block"></div>

        <div class="max-w-4xl mx-auto relative z-10">

            <!-- Error Alert -->
            @if ($errors->any())

                <div class="mb-6 md:mb-8 bg-red-400 border-4 border-black rounded-3xl p-4 md:p-6 shadow-[6px_6px_0px_#000] md:shadow-[8px_8px_0px_#000]">

                    <div class="flex items-center gap-2 md:gap-3 mb-3 md:mb-4">

                        <div class="w-10 h-10 md:w-12 md:h-12 bg-white border-4 border-black rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6 md:w-7 md:h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                            </svg>
                        </div>

                        <h3 class="text-xl md:text-2xl font-black text-black">
                            Terjadi Kesalahan
                        </h3>

                    </div>

                    <ul class="space-y-1 md:space-y-2">
                        @foreach ($errors->all() as $error)
                            <li class="font-bold text-black text-sm md:text-base">
                                • {{ $error }}
                            </li>
                        @endforeach
                    </ul>

                </div>

            @endif

            <!-- Main Card -->
            <div class="bg-white border-4 border-black rounded-[2rem] shadow-[8px_8px_0px_#000] md:shadow-[12px_12px_0px_#000] overflow-hidden">

                <!-- Banner -->
                <div class="bg-blue-400 border-b-4 border-black p-5 md:p-8">

                    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 md:gap-6">

                        <div>

                            <h1 class="text-4xl md:text-5xl lg:text-6xl font-black leading-none tracking-tight mb-2 md:mb-4">
                                Update
                                Report
                            </h1>

                            <p class="text-base md:text-xl font-bold text-black">
                                Edit detail laporan barang dengan tampilan modern.
                            </p>

                        </div>

                        <div class="flex gap-3 md:gap-4 flex-wrap">

                            <div class="bg-white border-4 border-black rounded-3xl px-4 py-3 md:px-5 md:py-4 shadow-[3px_3px_0px_#000] md:shadow-[5px_5px_0px_#000]">

                                <p class="text-xs md:text-sm font-black text-gray-700 mb-1">
                                    STATUS
                                </p>

                                <p class="text-lg md:text-xl font-black">
                                    {{ ucfirst($laporan->status) }}
                                </p>

                            </div>

                            <div class="bg-yellow-300 border-4 border-black rounded-3xl px-4 py-3 md:px-5 md:py-4 shadow-[3px_3px_0px_#000] md:shadow-[5px_5px_0px_#000]">

                                <p class="text-xs md:text-sm font-black text-gray-700 mb-1">
                                    REPORT ID
                                </p>

                                <p class="text-lg md:text-xl font-black">
                                    #{{ $laporan->id_laporan }}
                                </p>

                            </div>

                        </div>

                    </div>

                </div>

                <!-- Form -->
                <div class="p-5 md:p-8 lg:p-10">

                    <form action="{{ route('user.laporan.update', $laporan->id_laporan) }}"
                          method="POST"
                          enctype="multipart/form-data"
                          class="space-y-6 md:space-y-8">

                        @csrf
                        @method('PUT')

                        <!-- Jenis -->
                        <div>

                            <label for="jenis_laporan"
                                   class="block text-lg md:text-xl font-black mb-3 md:mb-4">
                                Jenis Laporan
                            </label>

                            <select
                                id="jenis_laporan"
                                name="jenis_laporan"
                                required
                                class="w-full rounded-2xl md:rounded-3xl border-4 border-black bg-[#f6f6f6] px-4 py-3 md:px-6 md:py-5 text-base md:text-lg font-bold focus:ring-0 focus:border-black shadow-[4px_4px_0px_#000] md:shadow-[5px_5px_0px_#000]"
                            >

                                <option value="hilang"
                                    {{ old('jenis_laporan', $laporan->jenis_laporan) == 'hilang' ? 'selected' : '' }}>
                                    Kehilangan Barang
                                </option>

                                <option value="ditemukan"
                                    {{ old('jenis_laporan', $laporan->jenis_laporan) == 'ditemukan' ? 'selected' : '' }}>
                                    Menemukan Barang
                                </option>

                            </select>

                            <x-input-error
                                :messages="$errors->get('jenis_laporan')"
                                class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                            />

                        </div>

                        <!-- Nama Barang -->
                        <div>

                            <label for="nama_barang"
                                   class="block text-lg md:text-xl font-black mb-3 md:mb-4">
                                Nama Barang
                            </label>

                            <x-text-input
                                id="nama_barang"
                                class="block w-full rounded-2xl md:rounded-3xl border-4 border-black bg-[#f6f6f6] px-4 py-3 md:px-6 md:py-5 text-base md:text-lg font-bold focus:ring-0 focus:border-black shadow-[4px_4px_0px_#000] md:shadow-[5px_5px_0px_#000]"
                                type="text"
                                name="nama_barang"
                                :value="old('nama_barang', $laporan->nama_barang)"
                                required
                                autofocus
                                placeholder="Masukkan nama barang"
                            />

                            <x-input-error
                                :messages="$errors->get('nama_barang')"
                                class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                            />

                        </div>

                        <!-- Kategori -->
                        <div>

                            <label for="kategori"
                                   class="block text-lg md:text-xl font-black mb-3 md:mb-4">
                                Kategori
                            </label>

                            <x-text-input
                                id="kategori"
                                class="block w-full rounded-2xl md:rounded-3xl border-4 border-black bg-[#f6f6f6] px-4 py-3 md:px-6 md:py-5 text-base md:text-lg font-bold focus:ring-0 focus:border-black shadow-[4px_4px_0px_#000] md:shadow-[5px_5px_0px_#000]"
                                type="text"
                                name="kategori"
                                :value="old('kategori', $laporan->kategori)"
                                required
                                placeholder="Elektronik, Dokumen, Aksesoris"
                            />

                            <x-input-error
                                :messages="$errors->get('kategori')"
                                class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                            />

                        </div>

                        <!-- Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">

                            <!-- Tanggal -->
                            <div>

                                <label for="tanggal_kejadian"
                                       class="block text-lg md:text-xl font-black mb-3 md:mb-4">
                                    Tanggal Kejadian
                                </label>

                                <x-text-input
                                    id="tanggal_kejadian"
                                    class="block w-full rounded-2xl md:rounded-3xl border-4 border-black bg-[#f6f6f6] px-4 py-3 md:px-6 md:py-5 text-base md:text-lg font-bold focus:ring-0 focus:border-black shadow-[4px_4px_0px_#000] md:shadow-[5px_5px_0px_#000]"
                                    type="date"
                                    name="tanggal_kejadian"
                                    :value="old('tanggal_kejadian', $laporan->tanggal_kejadian->format('Y-m-d'))"
                                    required
                                />

                                <x-input-error
                                    :messages="$errors->get('tanggal_kejadian')"
                                    class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                                />

                            </div>

                            <!-- Kontak -->
                            <div>

                                <label for="kontak"
                                       class="block text-lg md:text-xl font-black mb-3 md:mb-4">
                                    Kontak
                                </label>

                                <x-text-input
                                    id="kontak"
                                    class="block w-full rounded-2xl md:rounded-3xl border-4 border-black bg-[#f6f6f6] px-4 py-3 md:px-6 md:py-5 text-base md:text-lg font-bold focus:ring-0 focus:border-black shadow-[4px_4px_0px_#000] md:shadow-[5px_5px_0px_#000]"
                                    type="text"
                                    name="kontak"
                                    :value="old('kontak', $laporan->kontak)"
                                    required
                                    placeholder="Masukkan kontak"
                                />

                                <x-input-error
                                    :messages="$errors->get('kontak')"
                                    class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                                />

                            </div>

                        </div>

                        <!-- Deskripsi -->
                        <div>

                            <label for="deskripsi"
                                   class="block text-lg md:text-xl font-black mb-3 md:mb-4">
                                Deskripsi Lengkap
                            </label>

                            <textarea
                                id="deskripsi"
                                name="deskripsi"
                                required
                                placeholder="Jelaskan detail barang..."
                                class="w-full h-36 md:h-44 rounded-2xl md:rounded-3xl border-4 border-black bg-[#f6f6f6] px-4 py-3 md:px-6 md:py-5 text-base md:text-lg font-bold focus:ring-0 focus:border-black shadow-[4px_4px_0px_#000] md:shadow-[5px_5px_0px_#000] resize-none"
                            >{{ old('deskripsi', $laporan->deskripsi) }}</textarea>

                            <x-input-error
                                :messages="$errors->get('deskripsi')"
                                class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                            />

                        </div>

                        <!-- Current Image -->
                        @if($laporan->foto)

                            <div>

                                <label class="block text-lg md:text-xl font-black mb-3 md:mb-4">
                                    Foto Saat Ini
                                </label>

                                <div class="bg-yellow-300 border-4 border-black rounded-[1.5rem] md:rounded-[2rem] p-4 md:p-5 shadow-[4px_4px_0px_#000] md:shadow-[6px_6px_0px_#000] inline-block">

                                    <img
                                        src="{{ asset('storage/'.$laporan->foto) }}"
                                        alt="Foto Barang"
                                        class="w-full max-w-[200px] md:max-w-sm rounded-xl md:rounded-2xl border-4 border-black object-cover"
                                    >

                                </div>

                            </div>

                        @endif

                        <!-- Upload -->
                        <div>

                            <label for="foto"
                                   class="block text-lg md:text-xl font-black mb-3 md:mb-4">
                                Update Foto Barang
                            </label>

                            <div class="bg-pink-300 border-4 border-black rounded-[1.5rem] md:rounded-[2rem] p-4 md:p-6 shadow-[4px_4px_0px_#000] md:shadow-[6px_6px_0px_#000]">

                                <input
                                    id="foto"
                                    type="file"
                                    name="foto"
                                    accept="image/*"
                                    class="block w-full text-sm md:text-base font-bold text-black
                                    file:mr-3 md:file:mr-4
                                    file:rounded-xl md:file:rounded-2xl
                                    file:border-4
                                    file:border-black
                                    file:bg-white
                                    file:px-4 md:file:px-6
                                    file:py-3 md:file:py-4
                                    file:font-black
                                    file:text-black
                                    hover:file:-translate-y-1
                                    hover:file:translate-x-1
                                    file:transition-all
                                    file:text-sm md:file:text-base"
                                >

                                <p class="mt-3 md:mt-4 font-bold text-black text-sm md:text-base">
                                    Kosongkan jika tidak ingin mengganti foto.
                                </p>

                            </div>

                            <x-input-error
                                :messages="$errors->get('foto')"
                                class="mt-2 md:mt-3 text-red-600 font-bold text-sm md:text-base"
                            />

                        </div>

                        <!-- Action -->
                        <div class="flex flex-col sm:flex-row gap-4 md:gap-5 pt-4">

                            <a href="{{ route('user.dashboard') }}"
                               class="flex-1 inline-flex justify-center items-center px-5 py-4 md:px-6 md:py-5 bg-white border-4 border-black rounded-2xl md:rounded-3xl text-lg md:text-xl font-black shadow-[4px_4px_0px_#000] md:shadow-[6px_6px_0px_#000]
                               hover:-translate-y-1 hover:translate-x-1 transition-all duration-200">
                                Batal
                            </a>

                            <button
                                type="submit"
                                class="flex-1 px-5 py-4 md:px-6 md:py-5 bg-lime-300 border-4 border-black rounded-2xl md:rounded-3xl text-lg md:text-xl font-black shadow-[4px_4px_0px_#000] md:shadow-[6px_6px_0px_#000]
                                hover:-translate-y-1 hover:translate-x-1
                                active:translate-y-1 active:translate-x-1 active:shadow-none
                                transition-all duration-200"
                            >
                                Update Laporan
                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>