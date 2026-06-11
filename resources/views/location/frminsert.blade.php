<div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <h6>Input {{ $title }} Data</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
<form action="{{ route('location.store') }}" method="POST" id="frm">
  @csrf

  <div class="m-3">
    <label for="location_name" class="form-label">Location Name</label>
    <input type="text" class="form-control" id="location_name" name="location_name" placeholder="Input Location Name">
  </div>
  <div class="m-3">
    <label for="max_motorcycle" class="form-label">Max Motorcycle</label>
    <input type="text" class="form-control" id="max_motorcycle" name="max_motorcycle" placeholder="Input Max Motorcycle">
  </div>
  <div class="m-3">
    <label for="max_car" class="form-label">Max Car</label>
    <input type="text" class="form-control" id="max_car" name="max_car" placeholder="Input Max Car">
  </div>
  <div class="m-3">
    <label for="max_other" class="form-label">Max Truck/Bus/Other</label>
    <input type="text" class="form-control" id="max_other" name="max_other" placeholder="Input Max Truck/Bus/Other">
  </div>
  <div class="m-3 text-end">
    <a href="{{route('location.index')}}" class="btn btn-outline-secondary">Cancel</a>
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
        var locationName = document.getElementById('location_name');
        var maxMotorcycle = document.getElementById('max_motorcycle');
        var maxCar = document.getElementById('max_car');
        var maxOther = document.getElementById('max_other');

        function isIntegerValue(v) {
          return /^\d+$/.test(String(v).trim());
        }

        btnSimpan.addEventListener('click', function(){
          if (!locationName || locationName.value.trim() === ''){
            if(locationName) locationName.focus();
            if (window.swal) swal('Invalid Data!', 'Location Name cannot be empty!', 'error');
            else alert('Location Name cannot be empty!');
            return;
          }
          if (!maxMotorcycle || maxMotorcycle.value.trim() === ''){
            maxMotorcycle.focus();
            if (window.swal) swal('Invalid Data!', 'Max Motorcycle cannot be empty!', 'error');
            else alert('Max Motorcycle cannot be empty!');
            return;
          }
          if (!isIntegerValue(maxMotorcycle.value)){
            maxMotorcycle.focus();
            if (window.swal) swal('Invalid Data!', 'Max Motorcycle must be a positive integer!', 'error');
            else alert('Max Motorcycle must be a positive integer!');
            return;
          }
          if (!maxCar || maxCar.value.trim() === ''){
            maxCar.focus();
            if (window.swal) swal('Invalid Data!', 'Max Car cannot be empty!', 'error');
            else alert('Max Car cannot be empty!');
            return;
          }
          if (!isIntegerValue(maxCar.value)){
            maxCar.focus();
            if (window.swal) swal('Invalid Data!', 'Max Car must be a positive integer!', 'error');
            else alert('Max Car must be a positive integer!');
            return;
          }
          if (!maxOther || maxOther.value.trim() === ''){
            maxOther.focus();
            if (window.swal) swal('Invalid Data!', 'Max Truck/Bus/Other cannot be empty!', 'error');
            else alert('Max Truck/Bus/Other cannot be empty!');
            return;
          }
          if (!isIntegerValue(maxOther.value)){
            maxOther.focus();
            if (window.swal) swal('Invalid Data!', 'Max Truck/Bus/Other must be a positive integer!', 'error');
            else alert('Max Truck/Bus/Other must be a positive integer!');
            return;
          }

          // all good — disable button to prevent duplicate submits and show feedback
          if (btnSimpan) {
            btnSimpan.disabled = true;
            btnSimpan.textContent = 'Saving...';
          }
          frm.submit();
        });
      })();
    </script>
    </div>