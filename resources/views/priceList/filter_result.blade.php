<table class="table table-bordered table-striped table-hover" id="datatable">
    <thead>
    <tr>
        <th>Sr No</th>
        <th>Name</th>
        <th>Category</th>
        <th>Product Type</th>
        <th>Company Name</th>
        <th>Voltage</th>
        <th>Catalogue</th>
        <th>Brochure</th>
        @can('edit_users', 'delete_users')
        <th class="text-center">Actions</th>
        @endcan
    </tr>
    </thead>
    <tbody>
        @php
            $x = 1;
        @endphp
    @foreach($prices as $price)
        <tr>
            <td>{{ $x++ }}</td>
            <td>{{ $price->name }}</td>
            <td>{{ $price->category->name }}</td>
            <td>{{ $price->type->name }}</td>
            <td>{{ $price->brand->name }}</td>
            <td>{{ $price->voltage->name }}</td>
            <td>
                @if ($price->price_catalogue != null)
                    <a target="_blank" href="{{ $price->price_catalogue }}" ><i class="fa fa-download"></i> Download </a>
                @else
                    N\A
                @endif
            </td>
            <td>
                @if ($price->brochure != null)
                    <a target="_blank" href="{{ $price->brochure }}"><i class="fa fa-download"></i> Download</a>
                @else
                     N\A
                @endif
            </td>
            @can(['edit_users','delete_users'])
            <td class="text-center">
                @include('shared.action',[
                    'entity' => 'priceLists',
                    'id'=>$price->id
                ])
            </td>
            @endcan
        </tr>
    @endforeach
    </tbody>
</table>
<script>
    $(document).ready(function() {
        $('#datatable').DataTable();
    });
</script>
