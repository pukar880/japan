<div style="float:right;margin-top: -22px;">
    {{--{{$system_info_file->count()}}<br>--}}
    {{--{{$system_info_file->currentPage()}}<br>--}}
    {{--{{$system_info_file->firstItem()}}<br>--}}
    {{--{{$system_info_file->hasPages()}}<br>--}}
    {{--{{$system_info_file->hasMorePages()}}<br>--}}
    {{--{{$system_info_file->onFirstPage()}}<br>--}}
    {{--perPage : {{$system_info_file->perPage()}}<br>--}}
    {{--total : {{$system_info_file->total()}}<br>--}}

    {{ $system_info_file->appends(Request::all())->render('pagination::bootstrap-4') }}
</div>
