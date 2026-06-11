<div class="col-12">
          <div class="card mb-4">
            <div class="card-header pb-0">
              <h6>{{ $title }} Data</h6>
            </div>
            <div class="card-body px-0 pt-0 pb-2">
              <div class="table-responsive p-0">
                <table class="table align-items-center justify-content-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No.</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Action</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Location Name</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Max Motorcycles</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder text-center opacity-7 ps-2">Max Car</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Max Truck/Bus/Other</th>
                    </tr>
                  </thead>
                  <tbody>
                      @foreach ($datas as $nmr => $data)
                    <tr class="cursor-pointer">
                      <td>
                        <p class="text-sm font-weight-bold text-center">{{ $nmr + 1 }}.</p>
                      </td>
                      <td> 
                          <a href="{{ route('location.edit', $data->id) }}" title="Edit"><i class="fa fa-pen"></i></a>
                          <button type="button" class="border-0 bg-transparent" title="Delete" id="hapus" onclick="hapus(event, this)" data-id="{{ $data->id }}"><i class="fa fa-trash"></i></button>
                      </td>
                      <td class="text-sm">{{ $data->location_name }}</td>
                      <td class="text-sm">{{ $data->max_motorcycle }}</td>
                      <td class="text-sm text-center">{{ $data->max_car }}</td>
                      <td class="text-sm">{{ $data->max_other }}</td>
                    </tr>
                      @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
</div>