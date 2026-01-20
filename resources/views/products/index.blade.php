<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Data Products - Platycerium.com</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: rgb(133, 133, 133)">

    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-12">

                <div class="text-center mb-4">
                    <h3 class="my-4">JUAL IKAN</h3>
                    <h5>
                        <a href="https://santrikoding.com" target="_blank">www.ikan.com</a>
                    </h5>
                    <hr>
                </div>

                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">

                        <a href="{{ route('products.create') }}" class="btn btn-success mb-3">
                            ADD PRODUCT
                        </a>

                        <table class="table table-bordered table-striped">
                            <thead class="table-light">
                                <tr>
                                    <th class="text-center">IMAGE</th>
                                    <th>TITLE</th>
                                    <th>PRICE</th>
                                    <th>STOCK</th>
                                    <th class="text-center" style="width: 20%">ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                    <tr>
                                        <td class="text-center">
                                            <img 
                                                src="{{ asset('storage/products/'.$product->image) }}" 
                                                class="rounded"
                                                style="width: 120px"
                                                alt="{{ $product->title }}"
                                            >
                                        </td>
                                        <td>{{ $product->title }}</td>
                                        <td>{{ 'Rp ' . number_format($product->price, 2, ',', '.') }}</td>
                                        <td>{{ $product->stock }}</td>
                                        <td class="text-center">
                                            <form 
                                                onsubmit="return confirm('Apakah Anda Yakin ?');" 
                                                action="{{ route('products.destroy', $product->id) }}" 
                                                method="POST"
                                            >
                                                <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-dark">
                                                    SHOW
                                                </a>
                                                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary">
                                                    EDIT
                                                </a>

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    DELETE
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center alert alert-danger mb-0">
                                            Data Products belum ada.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <!-- PAGINATION BOOTSTRAP 5 -->
                        <div class="d-flex justify-content-center mt-3">
                            {{ $products->links('pagination::bootstrap-5') }}
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'BERHASIL',
                text: '{{ session('success') }}',
                showConfirmButton: false,
                timer: 2000
            });
        @elseif(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'GAGAL!',
                text: '{{ session('error') }}',
                showConfirmButton: false,
                timer: 2000
            });
        @endif
    </script>

</body>
</html>