<table class="table">
    <thead>
        <tr>
            <th>Code</th>
            <th>Name</th>
            <th>Unit Code</th>
            <th>Category Code</th>
            <th>Price</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($products as $product)
            <tr>
                <td>{{ $product->code }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->unit_code }}</td>
                <td>{{ $product->category_code }}</td>
                <td>{{ $product->price }}</td>
                <td>{{ $product->status }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">Tidak ada produk</td>
            </tr>
        @endforelse
    </tbody>
</table>
