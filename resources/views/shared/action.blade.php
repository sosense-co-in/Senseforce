@can('edit_users')
    <a href="{{ route($entity.'.edit',$id)  }}" class="btn btn-sm btn-light">
        ✏️ Edit</a>
@endcan

@can('delete_users')
    {!! Form::open( ['method' => 'delete', 'url' => route($entity.'.destroy', $id), 'style' => 'display: inline', 'onSubmit' => 'return confirm("Are you sure wanted to delete it?")']) !!}
        <button type="submit" class="btn-delete btn btn-sm btn-light">
            ❌
        </button>
    {!! Form::close() !!}
@endcan
