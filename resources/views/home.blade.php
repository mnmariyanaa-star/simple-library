<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Simple Library</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
  <h1 class="text-center mb-4">📚 Simple Library</h1>

  <!-- Alert -->
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <!-- Form Search -->
  <div class="card mb-4 shadow">
    <div class="card-body">
      <form action="{{ route('home') }}" method="GET" class="row g-2">
        <div class="col-md-10">
          <input type="text" name="search" class="form-control" 
                 placeholder="Cari judul atau author..."
                 value="{{ $search ?? '' }}">
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-secondary w-100">Search</button>
        </div>
      </form>
    </div>
  </div>

  <!-- Form tambah buku -->
  <div class="card mb-4 shadow">
    <div class="card-header bg-dark text-white">Tambah Buku</div>
    <div class="card-body">
      <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
          <div class="col-md-3">
            <input type="text" name="title" class="form-control" placeholder="Title" required>
          </div>
          <div class="col-md-3">
            <input type="text" name="author" class="form-control" placeholder="Author" required>
          </div>
          <div class="col-md-2">
            <input type="number" name="year" class="form-control" placeholder="Year">
          </div>
          <div class="col-md-2">
            <input type="file" name="cover" class="form-control">
          </div>
          <div class="col-md-2">
            <button type="submit" class="btn btn-primary w-100">Add</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <!-- Tabel buku -->
  <div class="card shadow">
    <div class="card-body">
      <table class="table table-hover">
        <thead class="table-dark">
          <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Year</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($books as $book)
          <tr>
            <td>{{ $book->id }}</td>
            <td>{{ $book->title }}</td>
            <td>{{ $book->author }}</td>
            <td>{{ $book->year ?? '-' }}</td>
            <td>
              <!-- Tombol Detail -->
              <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal{{ $book->id }}">
                Detail
              </button>

              <!-- Tombol Edit -->
              <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#editModal{{ $book->id }}">
                Edit
              </button>

              <!-- Tombol Delete -->
              <form action="{{ route('books.destroy', $book->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this book?');">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
              </form>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="5" class="text-center text-muted">No books found</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- Modal Detail & Edit -->
  @foreach($books as $book)
  <!-- Detail -->
  <div class="modal fade" id="detailModal{{ $book->id }}" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-info text-white">
          <h5 class="modal-title">{{ $book->title }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body text-center">
          <img src="{{ $book->cover ? asset('storage/'.$book->cover) : asset('images/no-image.jpg') }}" 
               class="mb-3 rounded shadow" width="150">
          <p><strong>Author:</strong> {{ $book->author }}</p>
          <p><strong>Year:</strong> {{ $book->year ?? 'N/A' }}</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Edit -->
  <div class="modal fade" id="editModal{{ $book->id }}" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-warning">
          <h5 class="modal-title">Edit Book</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
              <label>Title</label>
              <input type="text" name="title" class="form-control" value="{{ $book->title }}" required>
            </div>
            <div class="mb-3">
              <label>Author</label>
              <input type="text" name="author" class="form-control" value="{{ $book->author }}" required>
            </div>
            <div class="mb-3">
              <label>Year</label>
              <input type="number" name="year" class="form-control" value="{{ $book->year }}">
            </div>
            <div class="mb-3">
              <label>Current Cover</label><br>
              <img src="{{ $book->cover ? asset('storage/'.$book->cover) : asset('images/no-image.jpg') }}"
                   class="mb-2 rounded shadow" width="100">
            </div>
            <div class="mb-3">
              <label>New Cover (optional)</label>
              <input type="file" name="cover" class="form-control">
            </div>
            <button type="submit" class="btn btn-success w-100">Update</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  @endforeach

  <footer class="text-center mt-4 text-muted">&copy; {{ date('Y') }} Simple Library</footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
