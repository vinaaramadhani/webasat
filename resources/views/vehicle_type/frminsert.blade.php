<div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <h6>Input {{ $title }} Data</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-3">
<form action="{{ route('vehicle_type.store') }}" method="POST" id="frm">
  @csrf
    <div class="mb-3">
        <label for="jenis" class="form-label">Vehicle Type</label>
        <input type="text" class="form-control" id="jenis" name="jenis" placeholder="Input Vehicle Type">
    </div>
    <div class="mb-3">
        <label for="perjam_pertama" class="form-label">First Hour Charges</label>
        <input type="text" class="form-control" id="perjam_pertama" name="perjam_pertama" placeholder="Input First Hour Charges">
    </div>
    <div class="mb-3">
        <label for="perjam_berikutnya" class="form-label">Next Hourly Charges</label>
        <input type="text" class="form-control" id="perjam_berikutnya" name="perjam_berikutnya" placeholder="Input Next Hourly Charges">
    </div>
    <div class="mb-3">
      <label for="max_perhari" class="form-label">Max Cost Per Day</label>
      <input type="text" class="form-control" id="max_perhari" name="max_perhari" placeholder="Input Max Cost Per Day">
    </div>
  <div class="m-3 text-end">
    <a href="{{route('vehicle_type.index')}}" class="btn btn-outline-secondary">Cancel</a>
    <button type="submit" id="btnSimpan" class="btn btn-outline-primary">
      Save now {{$title}}
    </button>
  </div>
</form>
              </div>
            </div>
          </div>
        </div>
    <script>
      (function(){
        var frm = document.getElementById('frm');
        var btnSimpan = document.getElementById('btnSimpan');
        var jenis = document.getElementById('jenis');
        var perjamPertama = document.getElementById('perjam_pertama');
        var perjamBerikutnya = document.getElementById('perjam_berikutnya');
        var maxCost = document.getElementById('max_perhari');

        function isIntegerValue(v) {
          return /^\d+$/.test(String(v).trim());
        }

        btnSimpan.addEventListener('click', function(){
          if (!jenis || jenis.value.trim() === ''){
            if(jenis) jenis.focus();
            if(window.swal) swal('Invalid Data!', 'Vehicle Type cannot be empty!', 'error');
            else alert('Vehicle Type cannot be empty!');
            return;
          }
          if (!perjamPertama || perjamPertama.value.trim() === ''){
            perjamPertama.focus();
            if(window.swal) swal('Invalid Data!', 'First Hour Charges cannot be empty!', 'error');
            else alert('First Hour Charges cannot be empty!');
            return;
          }
          if (!isIntegerValue(perjamPertama.value)){
            perjamPertama.focus();
            if(window.swal) swal('Invalid Data!', 'First Hour Charges must be integer!', 'error');
            else alert('First Hour Charges must be integer!');
            return;
          }
          if (!perjamBerikutnya || perjamBerikutnya.value.trim() === ''){
            perjamBerikutnya.focus();
            if(window.swal) swal('Invalid Data!', 'Next Hourly Charges cannot be empty!', 'error');
            else alert('Next Hourly Charges cannot be empty!');
            return;
          }
          if (!isIntegerValue(perjamBerikutnya.value)){
            perjamBerikutnya.focus();
            if(window.swal) swal('Invalid Data!', 'Next Hourly Charges must be integer!', 'error');
            else alert('Next Hourly Charges must be integer!');
            return;
          }
          if (!maxCost || maxCost.value.trim() === ''){
            maxCost.focus();
            if(window.swal) swal('Invalid Data!', 'Max Cost Per Day cannot be empty!', 'error');
            else alert('Max Cost Per Day cannot be empty!');
            return;
          }
          if (!isIntegerValue(maxCost.value)){
            maxCost.focus();
            if(window.swal) swal('Invalid Data!', 'Max Cost Per Day must be integer!', 'error');
            else alert('Max Cost Per Day must be integer!');
            return;
          }

          if (btnSimpan){ btnSimpan.disabled = true; btnSimpan.textContent = 'Saving...'; }
          frm.submit();
        });
      })();
    </script>
    </div>