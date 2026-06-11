<div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <h6>Input {{ $title }} Data</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <form action="{{ route('transaction.store') }}" method="post" id="frm" enctype="multipart/form-data">
                @csrf
                
              <div class="table-responsive p-0">
        
              <!-- Modal -->
                <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Modal title</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                      <div id="frmClass">
                        <div class="mb-3">
                          <label for="nama_kelas" class="form-label">Class Name</label>
                          <input type="text" class="form-control" id="modal_nama_kelas" name="nama_kelas" 
                          placeholder="Input Class Name">
                        </div>
                         <div class="mb-3">
                          <label for="modal_tahun_ajaran" class="form-label">School Year</label>
                          <input type="text" class="form-control" id="modal_tahun_ajaran" name="modal_tahun_ajaran" 
                          placeholder="Input School Year">
                        </div>
                      </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary">Understood</button>
                    </div>
                    </div>
                </div>
                </div>
<div class="m-3">
  <label for="borrower_name" class="form-label">transaction Name</label>
  <input type="text" class="form-control" id="borrower_name" name="borrower_name" placeholder="Input transaction Name">
</div>
<div class="m-3">
  <label for="jk" class="form-label">Gender</label>
  <select class="form-select" id="jk" name="jk">
    <option value="">Select Gender</option>
    <option value="L">Male</option>
    <option value="P">Female</option>
  </select>
</div>
<div class="m-3">
  <label for="alamat" class="form-label">Address</label>
  <textarea class="form-control" id="alamat" name="alamat" placeholder="Input Address" rows="5"></textarea>
</div>
<div class="m-3">
  <label for="no_telepon" class="form-label">Phone Number</label>
  <input type="text" class="form-control" id="no_telepon" name="no_telepon" placeholder="Input Phone Number">
</div>
<div class="m-3">
  <label for="email" class="form-label">Email</label>
  <input type="text" class="form-control" id="email" name="email" placeholder="Input Email">
</div>
<div class="m-3">
  <label for="password" class="form-label">Password</label>
  <input type="password" class="form-control" id="password" name="password" placeholder="Input Password">
</div>
  <div class="m-3">
    <label for="status" class="form-label">Status</label>
    <select class="form-select" id="status" name="status">
         <option value="">Select Status</option>
         <option value="student">Student</option>
         <option value="teacher">Teacher</option>
         <option value="general">General</option>
         <option value="staff">Staff</option>
    </select>
  </div>
<div class="m-3">
  <label for="nip" class="form-label">NIP</label>
  <input type="text" class="form-control" id="nip" name="nip" placeholder="Input NIP">
</div>
<div class="m-3">
  <label for="nuptk" class="form-label">NUPTK</label>
  <input type="text" class="form-control" id="nuptk" name="nuptk" placeholder="Input NUPTK">
</div>
<div class="m-3">
  <label for="nik" class="form-label">NIK</label>
  <input type="text" class="form-control" id="nik" name="nik" placeholder="Input NIK">
</div>
<div class="m-3">
  <label for="nisn" class="form-label">NISN</label>
  <input type="text" class="form-control" id="nisn" name="nisn" placeholder="Input NISN">
</div>
  <div class="m-3">
    <label for="status" class="form-label">Class</label>
    <div class="row">
        <div class="col-md-9">
            <select class="form-select" id="kelas" name="kelas">
                <option value="">Select Class</option>
                <option value="X">X</option>
                <option value="XI">XI</option>
                <option value="XII">XII</option>
            </select>
        </div>
    <div class="col-md-3 d-flex align-items-end mt-3 mt-md-0">
            <button type="button" class="btn btn-primary w-100" data-bs-toggle="modal" data-bs-target="#staticBackdrop"> Add New Class</button>
    </div>
    </div>
</div>
  </div>
  <div class="m-3">
  <label for="tahun_ajaran" class="form-label">School Year</label>
  <select class="form-select" id="tahun_ajaran" name="tahun_ajaran">
    <option value="">Select School Year</option>
    <option value="2020/2021">2020/2021</option>
    <option value="2021/2022">2021/2022</option>
  </select>
</div>
  <div class="m-3">
     <label for="foto" class="form-label">Photo</Label>
    <input type="file" class="form-control" id="foto" name="foto"
        placeholder="Enter Product Photo" value="{{ old('foto') }}">
  </div>
  </div>
  <div class="m-3 text-end">
    <a href="{{ route('transaction.index') }}" class="btn btn-secondary me-3">Cancel</a>
    <button type="submit" class="btn btn-primary" id="btnSimpan"> Save New Borrower</button>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="modal fade" id= "kelas" 
            data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" 
            aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title" id="staticBackdropLabel"> Add New Class</h5>
                      <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                    FORM INPUT NEW CLASS
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="button" class="btn btn-primary">Save A New Class</button>
                    </div>
                </div>
            </div>
        </div>
    <script>
      (function(){
        var frm = document.getElementById('frm');
        var btnSimpan = document.getElementById('btnSimpan');
        var borrower_name = document.getElementById('borrower_name');
        var jk = document.getElementById('jk');

        if(!btnSimpan) return;

        btnSimpan.addEventListener('click', function(e){
          e.preventDefault();
          if(!borrower_name || borrower_name.value.trim() === ''){
            if(borrower_name) borrower_name.focus();
            swal("Invalid Data!", "Borrower name cannot be empty!", "error");
            return;
          }
          if(!jk || jk.value.trim() === ''){
            if(jk) jk.focus();
            swal("Invalid Data!", "Gender cannot be empty!", "error");
            return;
          }
          frm.submit();
        });
      })();
    </script>