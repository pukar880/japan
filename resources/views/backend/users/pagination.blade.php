<div style="float:right;margin-top: -22px;">
    {{--{{$users->count()}}<br>--}}
    {{--{{$users->currentPage()}}<br>--}}
    {{--{{$users->firstItem()}}<br>--}}
    {{--{{$users->hasPages()}}<br>--}}
    {{--{{$users->hasMorePages()}}<br>--}}
    {{--{{$users->onFirstPage()}}<br>--}}
    {{--perPage : {{$users->perPage()}}<br>--}}
    {{--total : {{$users->total()}}<br>--}}

    {{ $users->appends(Request::all())->render('pagination::bootstrap-4') }}
</div>
