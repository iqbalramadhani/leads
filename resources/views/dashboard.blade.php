<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Manajement Lead</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>

<body>
  <div class="container">
    <h3>Program Manajement Lead</h3>

    @if(session('success'))
    <div class="alert alert-success">
      {{ session('success') }}
    </div>
    @endif

    @if(session('error'))
    <div class="alert alert-danger">
      {{ session('error') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
    @endif

    <button class="btn btn-primary btn-sm" type="button" data-bs-toggle="modal" data-bs-target="#exampleModal">
      Tambah Lead
    </button>
    <table class="table">
      <thead>
        <tr>
          <th>Nama</th>
          <th>Email</th>
          <th>No. Telepon</th>
          <th>Produk</th>
          <th>Skor</th>
          <th>Status</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        @foreach($dataLead as $lead)
        <tr>
          <td>{{ $lead->name }}</td>
          <td>{{ $lead->email }}</td>
          <td>{{ $lead->phone }}</td>
          <td>{{ $lead->product_interest }}</td>
          <td>
            {{ $lead->score }}
          </td>
          <td>
            @if($lead->status == 'New')
            <span class="badge bg-success">New</span>
            @elseif($lead->status == 'Processing')
            <span class="badge bg-warning">Processing</span>
            @elseif($lead->status == 'Closed')
            <span class="badge bg-danger">Closed</span>
            @endif
          </td>
          </td>
          <td>
            <!-- Aksi seperti edit atau delete bisa ditambahkan di sini -->
             @if($lead->status == 'New')
             <a href="{{ route('leads.action',['id' => $lead->id, 'action' => 'followup']) }}" class="btn btn-sm btn-primary">Follow Up</a>
             @endif
             @if($lead->status == 'Processing' && $lead->score >= 20)
             <a href="{{ route('leads.action',['id' => $lead->id, 'action' => 'deal']) }}" class="btn btn-sm btn-success">Deal</a>
             @endif
             <a href="{{ route('leads.delete',$lead->id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Apakah anda yakin ingin menghapus data ini?')">Delete</a>
          </td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <form action="{{ route('leads.store') }}" method="POST">
      @csrf
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="name" class="form-control" placeholder="Masukkan Nama">
            </div>
            <div class="form-group mt-3">
              <label>Email</label>
              <input type="email" name="email" class="form-control" placeholder="Masukkan Email">
            </div>
            <div class="form-group mt-3">
              <label>No Telepon</label>
              <input type="text" name="phone" class="form-control" placeholder="Masukkan No Telepon">
            </div>
            <div class="form-group mt-3">
              <label>Produk</label>
              <input type="text" name="product_interest" class="form-control" placeholder="Masukkan Produk">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            <button type="submit" class="btn btn-primary">Save</button>
          </div>
        </div>
      </div>
    </form>
  </div>


  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>

</html>