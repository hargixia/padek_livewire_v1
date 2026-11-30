<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Validate;
use App\Http\Controllers\api_support;

use App\Models\data_materi;

new class extends Component
{

    use WithFileUploads;

    public $datas;

    public $url;

    public int $permainan_id = 0;
    public int $urutan_materi = 1;
    public string $nama_materi = '';
    public string $jenis_materi = '';
    public string $deskripsi_materi = '';
    public string $isi_materi = '';

    public bool $mode_upload = true;

    #[Validate('image|max:100024')] // 100MB
    public $gambar_upload;

    #[Validate('video|max:500024')] // 500MB
    public $video_upload;

    public $link_upload;

    /** Untuk gambar/video: upload | link */
    public string $sumber = 'upload';
    public string $tautan = '';
    public $berkas = null;

    public int $pos_tipe = 0;
    public $list_jenis = [
        ["tipe"=>"Gambar"   ,"hint"=>"jpg, png, gif"        ,"view"=>'pages::permainan.⚡materi-tambah-1'],
        ["tipe"=>"Teks"     ,"hint"=>"Silahkan Isi Teks"    ,"view"=>'pages::permainan.⚡materi-tambah-2'],
        ["tipe"=>"Video"    ,"hint"=>"mp4, mkv, avi"        ,"view"=>'pages::permainan.⚡materi-tambah-1']
    ];

    public function mount($data){
        $decrypt = api_support::my_decrypt($data);
        $this->datas = api_support::splitter(1,$decrypt);

        $this->permainan_id = $this->datas[1];
        $this->jenis_materi = $this->datas[2];
        $this->nama_materi = $this->datas[3];
        $this->deskripsi_materi = $this->datas[4];

        $data_materi = data_materi::where('permainan_id',$this->datas[1])->orderBy('urutan_materi','asc')->orderBy('updated_at','asc')->get();
        $count_dm = count($data_materi);

        $this->url = api_support::my_encrypt("materi>>".$this->permainan_id);

        if($count_dm == 0){
            $this->urutan_materi = 1;
        }else{
            $this->urutan_materi = $count_dm + 1;
        }

        $this->pos_tipe = $this->validasi_tipe($this->jenis_materi);

        if(Auth::user()->role_id != 1 && Auth::user()->role_id != 2){
            return redirect()->route('permainan.materi',['data'=>$data])->with('gagal',"Anda tidak memiliki akses untuk menambahkan materi.");
        }

        if($this->datas[0] != "tambah_materi" || $this->pos_tipe == 0){
            $parcel = $this->parcel_enc($this->permainan_id);
            return redirect()->route('permainan.materi',['data'=>$parcel])->with('gagal',"Tipe Materi ".$this->jenis_materi." Tidak Tersedia");
        }
    }

    public function parcel_enc($id)
    {
        return api_support::my_encrypt("materi" . ">>" . $id);
    }

    public function validasi_tipe($value){

        $pos = 0;

        switch ($value) {
            case $this->list_jenis[0]['tipe']:
                $pos = 1;
                break;
            case $this->list_jenis[1]['tipe']:
                $pos = 2;
                break;
            case $this->list_jenis[2]['tipe']:
                $pos = 3;
                break;
            default:
                $pos = 0;
                break;
        }

        return $pos;
    }

    public function ubah_mode_isi(){
        if($this->mode_upload == true){
            $this->mode_upload = false;
        }else{
            $this->mode_upload = true;
        }
    }

    public function save(){

        $status_upload = false;
        if ($this->sumber == "upload" && $this->jenis_materi != "Teks") {
            $isi = $this->berkas->store('materi/' . $this->jenis_materi, 'local');
            $status_upload = true;
        }else{
            $isi = $this->tautan;
        }

        data_materi::create([
            'permainan_id'     => $this->permainan_id,
            'urutan_materi'    => $this->urutan_materi,
            'nama_materi'      => $this->nama_materi,
            'deskripsi_materi' => $this->deskripsi_materi ?: null,
            'isi_materi'       => $isi,
            'jenis_materi'     => $this->jenis_materi ?: 'Teks',
            'upload_materi'    => $status_upload ?: false
        ]);
        return redirect()->route('permainan.materi',['data'=>$this->url])->with('sukses', 'Materi berhasil ditambahkan.');
    }

    public function kembali(){

        return redirect()->route('permainan.materi',['data'=>$this->url])->with('gagal', 'Materi Batal ditambahkan.');
    }

    public function render(){
        $pos = $this->pos_tipe - 1;
        return view($this->list_jenis[$pos]['view']);
    }

};
?>

