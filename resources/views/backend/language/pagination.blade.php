<div style="float:right;margin-top: -22px;">
    {{--{{$language->count()}}<br>--}}
    {{--{{$language->currentPage()}}<br>--}}
    {{--{{$language->firstItem()}}<br>--}}
    {{--{{$language->hasPages()}}<br>--}}
    {{--{{$language->hasMorePages()}}<br>--}}
    {{--{{$language->onFirstPage()}}<br>--}}
    {{--perPage : {{$language->perPage()}}<br>--}}
    {{--total : {{$language->total()}}<br>--}}

    {{ $language->appends(Request::all())->render('pagination::bootstrap-4') }}
</div>
