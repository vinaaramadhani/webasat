<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow-sm mb-4">
                <div class="card-header pb-0">
                    <h6>Input {{ $title }} Data</h6>
                </div>
                <div class="card-body pt-3 pb-2">
                    <form action="{{ route('location_reports.update', $data->id) }}" method="POST" id="frm">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="nama_location_report" class="form-label">location_report Name</label>
                            <input type="text" class="form-control" id="nama_location_report" name="nama_location_report" value="{{ $data->nama_location_report }}" placeholder="Input location_report Name">
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">Address</label>
                            <input type="text" class="form-control" id="alamat" name="alamat" value="{{ $data->alamat }}" placeholder="Input Address">
                        </div>

                        <div class="mb-3">
                            <label for="no_telpon" class="form-label">Phone Number</label>
                            <input type="text" class="form-control" id="no_telpon" name="no_telpon" value="{{ $data->no_telpon }}" placeholder="Input Phone Number">
                        </div>
                        <div class="text-end">
                            <a href="{{ route('location_reports.index') }}" class="btn btn-outline-secondary">Cancel</a>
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
    var nama_location_report = document.getElementById('nama_location_report');
    var alamat = document.getElementById('alamat');
    var no_telpon = document.getElementById('no_telpon');

    btnSimpan.addEventListener('click', function(){
        if(nama_location_report.value.trim() === ''){
            nama_location_report.focus();
            swal("Invalid Data!", "location_report Name cannot be empty!", "error");
        } else if(alamat.value.trim() === ''){
            alamat.focus();
            swal("Invalid Data!", "Address cannot be empty!", "error");
        } else if(no_telpon.value.trim() === ''){
            no_telpon.focus();
            swal("Invalid Data!", "Phone Number cannot be empty!", "error");
        } else {
            frm.submit();
        }
    });
</script>