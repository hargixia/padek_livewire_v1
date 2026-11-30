@php
    $label = 'mb-2 block text-sm font-bold text-[#3b1f14]';
    $base  = 'block w-full rounded-2xl border-2 bg-white px-4 py-3 text-base text-[#3b1f14] placeholder-[#b8a58a] outline-none transition focus:ring-4';
    $ok    = 'border-[#ecd9b0] focus:border-[#d4131b] focus:ring-[#d4131b]/15';
    $bad   = 'border-red-500 focus:ring-red-500/20';
    $err   = 'mt-2 text-sm font-semibold text-[#d4131b]';

    $ikonBuku    = 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25';
    $ikonPuzzle  = 'M14.25 6.087c0-.355.186-.676.401-.959.221-.29.349-.634.349-1.003 0-1.036-1.007-1.875-2.25-1.875s-2.25.84-2.25 1.875c0 .369.128.713.349 1.003.215.283.401.604.401.959v0a.64.64 0 01-.657.643 48.39 48.39 0 01-4.163-.3c.186 1.613.293 3.25.315 4.907a.656.656 0 01-.658.663v0c-.355 0-.676-.186-.959-.401a1.647 1.647 0 00-1.003-.349c-1.036 0-1.875 1.007-1.875 2.25s.84 2.25 1.875 2.25c.369 0 .713-.128 1.003-.349.283-.215.604-.401.959-.401v0c.31 0 .555.26.532.57a48.039 48.039 0 01-.642 5.056c1.518.19 3.058.309 4.616.354a.64.64 0 00.657-.643v0c0-.355-.186-.676-.401-.959a1.647 1.647 0 01-.349-1.003c0-1.035 1.008-1.875 2.25-1.875 1.243 0 2.25.84 2.25 1.875 0 .369-.128.713-.349 1.003-.215.283-.4.604-.4.959v0c0 .333.277.599.61.58a48.1 48.1 0 005.427-.63 48.05 48.05 0 00.582-4.717.532.532 0 00-.533-.57v0c-.355 0-.676.186-.959.401-.29.221-.634.349-1.003.349-1.035 0-1.875-1.007-1.875-2.25s.84-2.25 1.875-2.25c.37 0 .713.128 1.003.349.283.215.604.401.96.401v0a.656.656 0 00.658-.663 48.422 48.422 0 00-.37-5.36c-1.886.342-3.81.574-5.766.689a.578.578 0 01-.61-.58v0z';
    $ikonKalender = 'M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5';

    // warna tile pengganti thumbnail bergantian: merah, kuning, hijau
    $tema = [
        ['bg-[#fde8e8]', 'text-[#d4131b]'],
        ['bg-[#fff1c2]', 'text-[#b07d00]'],
        ['bg-[#dcf3df]', 'text-[#1f8a2e]'],
    ];

@endphp


<div>

    @php
        $label = 'mb-2 block text-sm font-bold text-[#3b1f14]';
        $base  = 'block w-full rounded-2xl border-2 bg-white px-4 py-3 text-base text-[#3b1f14] placeholder-[#b8a58a] outline-none transition focus:ring-4';
        $ok    = 'border-[#ecd9b0] focus:border-[#d4131b] focus:ring-[#d4131b]/15';
        $bad   = 'border-red-500 focus:ring-red-500/20';

        $ikon = [
            'Teks'   => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z',
            'Gambar' => 'M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 001.5-1.5V6a1.5 1.5 0 00-1.5-1.5H3.75A1.5 1.5 0 002.25 6v12a1.5 1.5 0 001.5 1.5zm10.5-11.25h.008v.008h-.008V8.25zm.375 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z',
            'Video'  => 'M21 12a9 9 0 11-18 0 9 9 0 0118 0zM15.91 11.672a.375.375 0 010 .656l-5.603 3.113a.375.375 0 01-.557-.328V8.887c0-.286.307-.466.557-.327l5.603 3.112z',
        ];

        // warna ikon card bergantian: merah, kuning, hijau
        $tema = [
            ['bg-[#fde8e8]', 'text-[#d4131b]'],
            ['bg-[#fff1c2]', 'text-[#b07d00]'],
            ['bg-[#dcf3df]', 'text-[#1f8a2e]'],
        ];
    @endphp

    {{-- Judul halaman --}}
    <div class="mb-6 flex items-center gap-4">
        <div class="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-[#d4131b] text-white shadow-[0_4px_0_#a30d14]">
            <svg class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $ikonBuku }}"/></svg>
        </div>
        <div>
            <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Materi : {{$datas[3]}}</h1>
            <p class="text-sm text-[#7a5a45] sm:text-base">Tipe Materi : {{$datas[2]}}</p>
        </div>
    </div>

    {{-- Pilih sumber --}}
    <fieldset>
        <legend class="{{ $label }}">Sumber {{ $jenis_materi }}</legend>
        <div class="inline-flex rounded-2xl border-2 border-[#ecd9b0] bg-[#fff8e8] p-1">
            @foreach (['upload' => 'Unggah file', 'link' => 'Tempel tautan'] as $nilai => $teks)
                <label class="cursor-pointer">
                    <input type="radio" wire:model.live="sumber" value="{{ $nilai }}" class="peer sr-only">
                    <span class="block rounded-xl px-4 py-2 text-sm font-bold text-[#7a5a45] transition peer-checked:bg-[#d4131b] peer-checked:text-white peer-focus-visible:ring-4 peer-focus-visible:ring-[#d4131b]/20">
                        {{ $teks }}
                    </span>
                </label>
            @endforeach
        </div>
    </fieldset>


    <form wire:submit='save' class="space-y-4 mt-5" novalidate>

        @if ($this->sumber =="upload")
           {{-- Unggah file --}}
            <div>
                <input id="berkas" type="file" wire:model="berkas" class="peer sr-only"
                        accept="{{ $jenis_materi === 'Video' ? 'video/mp4,video/webm,video/ogg' : 'image/jpeg,image/png,image/gif,image/webp' }}">
                <label for="berkas"
                        class="flex cursor-pointer flex-col items-center justify-center gap-2 rounded-2xl border-2 border-dashed {{ $errors->has('berkas') ? 'border-red-500' : 'border-[#ecd9b0]' }} bg-[#fff8e8] px-4 py-8 text-center transition hover:border-[#d4131b]/50 hover:bg-[#fff1d6] peer-focus-visible:ring-4 peer-focus-visible:ring-[#d4131b]/20">
                    <svg class="size-9 text-[#d4131b]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5"/></svg>
                    <span class="text-base font-extrabold">{{ $berkas ? 'Ganti file' : 'Pilih file ' . $jenis_materi }}</span>
                    <span class="text-xs text-[#7a5a45]">
                        {{ $jenis_materi === 'Video' ? 'MP4, WEBM, atau OGG. Maksimal 50 MB.' : 'JPG, PNG, GIF, atau WEBP. Maksimal 5 MB.' }}
                    </span>
                </label>

                <p wire:loading wire:target="berkas" class="mt-3 text-sm font-bold text-[#d4131b]" role="status">Mengunggah file...</p>
                @error('berkas') <p class="{{ $err }}" role="alert">{{ $message }}</p> @enderror

                @if ($berkas && ! $errors->has('berkas'))
                    <div class="mt-4 rounded-2xl border-2 border-[#ecd9b0] bg-white p-3">
                        @if ($jenis_materi === 'Gambar')
                            <img src="{{ $berkas->temporaryUrl() }}" alt="Pratinjau gambar" class="mx-auto max-h-72 rounded-xl object-contain">
                        @else
                            <p class="flex items-center gap-2 text-sm font-semibold">
                                <svg class="size-5 shrink-0 text-[#d4131b]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $ikon['Video'] }}"/></svg>
                                <span class="truncate">{{ $berkas->getClientOriginalName() }}</span>
                                <span class="shrink-0 text-[#7a5a45]">({{ number_format($berkas->getSize() / 1048576, 1, ',', '.') }} MB)</span>
                            </p>
                        @endif
                    </div>
                @endif
            </div>
        @else
            <div>
                <label for="tautan" class="{{ $label }}">Silahkan Masukan Link :</label>
                <input id="tautan" type="text" wire:model="tautan" placeholder="https://link-file.com/file1.png"
                        class="{{ $base }} {{ $errors->has('tautan') ? $bad : $ok }}">
                @error('tautan') <p class="{{ $err }}" role="alert">{{ $message }}</p> @enderror
            </div>
        @endif

        <div class="flex flex-col-reverse gap-3 pt-2 sm:flex-row sm:justify-end">
            <button type="submit" wire:loading.attr="disabled" wire:target="save"
                    class="flex items-center justify-center gap-2 rounded-2xl bg-[#f5b800] px-5 py-3 text-base font-extrabold text-[#3b1f14] shadow-[0_5px_0_#c48f00] transition hover:brightness-105 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#f5b800]/50 active:translate-y-[3px] active:shadow-[0_2px_0_#c48f00] disabled:cursor-not-allowed disabled:opacity-70">
                <span wire:loading.remove wire:target="save">Simpan Permainan</span>
                <span wire:loading wire:target="save">Menyimpan...</span>
            </button>

            <button type="button" wire:loading.attr="disabled" wire:click="kembali"
                    class="rounded-2xl border-2 border-[#ecd9b0] bg-white px-5 py-3 text-base font-extrabold text-[#7a5a45] transition hover:bg-[#fff1d6] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#d4131b]/20">
                    Batalkan
            </button>
        </div>
    </form>


</div>
