<div style="float:right;margin-top: -22px;">
    {{--{{$currency->count()}}<br>--}}
    {{--{{$currency->currentPage()}}<br>--}}
    {{--{{$currency->firstItem()}}<br>--}}
    {{--{{$currency->hasPages()}}<br>--}}
    {{--{{$currency->hasMorePages()}}<br>--}}
    {{--{{$currency->onFirstPage()}}<br>--}}
    {{--perPage : {{$currency->perPage()}}<br>--}}
    {{--total : {{$currency->total()}}<br>--}}

    {{ $currency->appends(Request::all())->render('pagination::bootstrap-4') }}
</div>
