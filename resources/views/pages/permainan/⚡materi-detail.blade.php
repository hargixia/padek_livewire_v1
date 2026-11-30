<?php

use App\Models\data_permainan;
use App\Models\data_materi;

use App\Http\Controllers\api_support;
use Illuminate\Support\Facades\Storage;

use Livewire\Component;

new class extends Component
{
    public $data;
    public $datas;

    public $materi_data;

    public $konten;

    public $hapus_tampil = false;

    public $allow = false;

    public function mount($data)
    {

        $dekripsi = api_support::my_decrypt($data);
        $splitter = api_support::splitter(1, $dekripsi);

        $id = $splitter[1] ?? 0;
        $valid_id = $this->cek_materi($id);

        if ($splitter[0] !== 'materi-detail' || $valid_id == false) {
            return redirect()->to('/permainan')->with('gagal', 'Data permainan tidak valid. Bukan materi');
        }else{
            switch ($this->materi_data['jenis_materi']) {
                case 'Teks':
                    $this->konten = $this->materi_data['isi_materi'];
                    break;

                case 'Gambar':
                case 'Video':

                    if($this->materi_data['upload_materi']){
                        $parcel = "Gambar-Private>>".$this->materi_data['isi_materi'];
                        $this->konten = api_support::my_encrypt($parcel);
                    }else{
                        $this->konten = $this->materi_data['isi_materi'];
                    }

                    break;

                default:
                    $this->konten = $this->materi_data['isi_materi'];
                    break;
            }

        }

    }

    public function cek_materi($id)
    {
        $materi = data_materi::where('id',$id)->first();
        $result = false;
        if ($materi) {
            $this->materi_data = $materi;
            if($materi->pembuat_id == Auth::user()->id || Auth::user()->role_id == 1){
                $this->allow = true;
            }
            $result = true;
        }

        return $result;
    }

    public function parcel_enc($id)
    {
        return api_support::my_encrypt("materi" . ">>" . $id);
    }

    public function hapus_materi(): void{
        $this->hapus_tampil = true;
    }

    public function batalHapus(): void
    {
        $this->reset('hapus_tampil');
    }

    public function hapus()
    {
        if($this->materi_data){
            $nomor          = $this->materi_data['urutan_materi'];
            $id_permainan   = $this->materi_data['permainan_id'];
            $upload_stat    = $this->materi_data['upload_materi'];
            $konten_path    = $this->materi_data['isi_materi'];
            $parcel         = $this->parcel_enc($id_permainan);

            data_materi::where('id',$this->materi_data['id'])->delete();

            if($upload_stat){
                Storage::disk('local')->delete($konten_path);
            }

            if($nomor > 1){
                $this->update_urutan($nomor,$id_permainan);
            }

            return redirect()->route('permainan.materi',['data'=>$parcel])->with('sukses', 'Materi berhasil Dihapus.');
        }
    }

    public function update_urutan($nomor,$id_permainan){
        $data   = data_materi::where('permainan_id',$id_permainan)->orderBy('urutan_materi','asc')->get();

        if(count($data) != 0){
            if(count($data) > 1){
                $i = 1;
                foreach ($data as $d) {
                    $d->update(['urutan_materi'=>$i]);
                    $i++;
                }
            }else{
                $data[0]->urutan_materi = 1;
                $data[0]->save();
            }
        }

    }

};
?>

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
            <h1 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Materi : {{$materi_data['nama_materi']}}</h1>
            <p class="text-sm text-[#7a5a45] sm:text-base">Tipe Materi : {{$materi_data['jenis_materi']}}</p>
        </div>
    </div>

    <div class="grid grid-flow-row">
        <div class="col">
            <div>
                <h3><strong>Nomor : {{ $materi_data['urutan_materi'] }}</strong></h3>
            </div>
        </div>

        @if ($allow)
            <div class="col-15">
                <button type="button" wire:loading.attr="disabled" wire:click="hapus_materi()"
                    class="rounded-2xl border-2 border-[#ecd9b0] bg-white px-5 py-3 text-base font-extrabold text-[#7a5a45] transition hover:bg-[#fff1d6] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#d4131b]/20">
                    Hapus Materi
                </button>
            </div>
        @endif
    </div>


    <div class="flex justify-center mt-5">
        @if ($materi_data['jenis_materi'] == "Gambar")
            @if ($materi_data['upload_materi'])
                <img src="{{ route('image-private', ['data' => $konten]) }}"
                 class="w-full h-full object-cover object-center"/>
            @else
                <img src="{{ $konten }}"
                    class="w-4/5 mx-auto block border-8 border-solid border-red-500 rounded-lg"/>
            @endif
        @endif
    </div>


    {{-- Modal konfirmasi hapus --}}
    @if ($hapus_tampil)
        <div class="fixed inset-0 z-50 flex items-end justify-center bg-[#3b1f14]/50 p-4 sm:items-center"
             role="alertdialog" aria-modal="true" aria-labelledby="judul-hapus"
             @keydown.escape.window="$wire.batalHapus()">

            <div class="absolute inset-0" wire:click="batalHapus" aria-hidden="true"></div>

            <div class="relative w-full max-w-sm rounded-3xl border-2 border-[#ecd9b0] bg-[#fff8e8] p-6 text-center shadow-2xl">
                <div class="mx-auto flex size-14 items-center justify-center rounded-full bg-[#fde8e8] text-[#d4131b]">
                    <svg class="size-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/></svg>
                </div>

                <h2 id="judul-hapus" class="mt-4 text-xl font-extrabold tracking-tight">Hapus Materi?</h2>
                <p class="mt-2 text-sm text-[#7a5a45]">
                    Materi <span class="font-bold text-[#3b1f14]">{{ $materi_data['nama_materi'] }}</span> akan dihapus permanen dan tidak bisa dikembalikan.
                </p>

                <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-center">
                    <button type="button" wire:click="batalHapus"
                            class="rounded-2xl border-2 border-[#ecd9b0] bg-white px-5 py-3 text-base font-extrabold text-[#7a5a45] transition hover:bg-[#fff1d6] focus:outline-none focus-visible:ring-4 focus-visible:ring-[#d4131b]/20">
                        Batal
                    </button>
                    <button type="button" wire:click="hapus" wire:loading.attr="disabled" wire:target="hapus"
                            class="rounded-2xl bg-[#d4131b] px-5 py-3 text-base font-extrabold text-white shadow-[0_5px_0_#a30d14] transition hover:brightness-110 focus:outline-none focus-visible:ring-4 focus-visible:ring-[#d4131b]/40 active:translate-y-[3px] active:shadow-[0_2px_0_#a30d14] disabled:cursor-not-allowed disabled:opacity-70">
                        <span wire:loading.remove wire:target="hapus">Ya, Hapus</span>
                        <span wire:loading wire:target="hapus">Menghapus...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>


