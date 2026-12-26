<tbody wire:partial="rows">
    @if (true)
        @foreach (['a', 'b'] as $row)
            <tr wire:key="row-{{ $row }}"><td>{{ $row }}</td></tr>
        @endforeach
    @endif
    @php(throw_if($this->fail, 'broken partial'))
</tbody>
