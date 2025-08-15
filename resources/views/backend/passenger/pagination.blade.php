<div style="float:right;margin-top: -22px;">
    {{ $passenger->appends(Request::all())->render('pagination::bootstrap-4') }}
</div>
