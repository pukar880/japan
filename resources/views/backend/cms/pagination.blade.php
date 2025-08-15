<div style="float:right;margin-top: -22px;">
    {{--{{$cms->count()}}<br>--}}
    {{--{{$cms->currentPage()}}<br>--}}
    {{--{{$cms->firstItem()}}<br>--}}
    {{--{{$cms->hasPages()}}<br>--}}
    {{--{{$cms->hasMorePages()}}<br>--}}
    {{--{{$cms->onFirstPage()}}<br>--}}
    {{--perPage : {{$cms->perPage()}}<br>--}}
    {{--total : {{$cms->total()}}<br>--}}

    {{ $cms->appends(Request::all())->render('pagination::bootstrap-4') }}
</div>
