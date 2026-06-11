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
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Vehicle Type</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">First Hour Charges</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Next Hourly Charges</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Max Cost Per Day</th>
                    </tr>
                  </thead>
                  <tbody>
                      @foreach ($datas as $nmr => $data)
                    <tr class="cursor-pointer">
                      <td>
                        <p class="text-sm font-weight-bold text-center">{{ $nmr + 1 }}.</p>
                      </td>
                      <td> 
                          <a href="{{ route('vehicle_type.edit', $data->id) }}" title="Edit"><i class="fa fa-pen"></i></a>
                          <button type="button" class="border-0 bg-transparent" title="Delete" id="hapus" onclick="hapus(event, this)" data-id="{{ $data->id }}"><i class="fa fa-trash"></i></button>
                      </td>
                      <td class="text-sm">{{ $data->jenis }}</td>
                      <td class="text-sm">{{ $data->perjam_pertama }}</td>
                      <td class="text-sm text-center">{{ $data->perjam_berikutnya }}</td>
                      <td class="text-sm text-center">{{ $data->max_perhari }}</td>
                    </tr>
                      @endforeach
                  </tbody>
                </table>
              </div>
            </div>
          </div>
</div>