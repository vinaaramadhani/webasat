<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header pb-0">
                    <h6>Input {{ $title }} Data</h6>
                </div>
                <div class="card-body pt-3 pb-2">
                    <form action="{{ route('location.update', $data->id) }}" method="POST" id="frm">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="judul" class="form-label">Title</label>
                            <input type="text" class="form-control" id="judul" name="judul" value="{{ $data->judul }}" placeholder="Input Book Title">
                        </div>

                        <div class="mb-3">
                            <label for="jenis" class="form-label">Type</label>
                            <input type="text" class="form-control" id="jenis" name="jenis" value="{{ $data->jenis }}" placeholder="Input Book Type">
                        </div>

                        <div class="mb-3">
                            <label for="tahun_terbit" class="form-label">Publication Year</label>
                            <input type="text" class="form-control" id="tahun_terbit" name="tahun_terbit" value="{{ $data->tahun_terbit }}" placeholder="Input Publication Year">
                        </div>

                        <div class="mb-3">
                            <label for="penulis" class="form-label">Writer</label>
                            <input type="text" class="form-control" id="penulis" name="penulis" value="{{ $data->penulis }}" placeholder="Input Book Writer">
                        </div>

                        <div class="mb-3">
                            <label for="penerbit" class="form-label">Publisher</label>
                            <input type="text" class="form-control" id="penerbit" name="penerbit" value="{{ $data->penerbit }}" placeholder="Input Book Publisher">
                        </div>

                        <div class="mb-3">
                            <label for="stok" class="form-label">Stock</label>
                            <input type="text" class="form-control" id="stok" name="stok" value="{{ $data->stok ?? 0 }}">
                        </div>

                        <div class="text-end">
                            <a href="{{ route('location.index') }}" class="btn btn-outline-secondary">Cancel</a>
                            <button type="button" id="btnSimpan" class="btn btn-outline-primary">
                                Save now {{ $title }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Validasi JS -->
<script>
    var frm = document.getElementById('frm');
    var btnSimpan = document.getElementById('btnSimpan');
    var judul = document.getElementById('judul');
    var jenis = document.getElementById('jenis');
    var tahun_terbit = document.getElementById('tahun_terbit');
    var penulis = document.getElementById('penulis');
    var penerbit = document.getElementById('penerbit');

    btnSimpan.addEventListener('click', function(){
        if(judul.value.trim() === ''){
            judul.focus();
            swal("Invalid Data!", "Title cannot be empty!", "error");
        } else if(jenis.value.trim() === ''){
            jenis.focus();
            swal("Invalid Data!", "Type cannot be empty!", "error");
        } else if(tahun_terbit.value.trim() === ''){
            tahun_terbit.focus();
            swal("Invalid Data!", "Publication Year cannot be empty!", "error");
        } else if(penulis.value.trim() === ''){
            penulis.focus();
            swal("Invalid Data!", "Writer cannot be empty!", "error");
        } else if(penerbit.value.trim() === ''){
            penerbit.focus();
            swal("Invalid Data!", "Publisher cannot be empty!", "error");
        } else {
            frm.submit();
        }
    });
</script>